<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use App\Models\PlotCategory;
use App\Models\PricingStructure;
use Auth;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use XMLReader;
use ZipArchive;

class KmlImportController extends Controller
{
    /**
     * Handle KML/KMZ upload and import plots.
     * @param Request $request
     * @return JsonResponse|null
     */
    public function store(Request $request): ?JsonResponse
    {
        $request->validate([
            'kml_file' => ['required','file'],
            'area_id'  => ['required','integer'],
        ],[
            'kml_file.required' => 'KML file is required',
            'kml_file.file'     => 'Only KML file type allowed',
        ]);

        try {
            // Prevent importing into the same area twice
            $exists = Plot::where('area_id', $request->area_id)->exists();
            if ($exists) {
                throw new RuntimeException("The target Area already have plots");
            }

            // Make sure prices are set for this area before importing plots
            $categories = PlotCategory::all();
            if (!$categories) {
                throw new RuntimeException("Plot category groups should be defined first before importing your kml file");
            }

            foreach ($categories as $category){
                $pricing = PricingStructure::where(['area_id'=>$request->area_id, 'category_id'=>$category->id])->first();
                if(!$pricing || !$pricing->sqm_price){
                    throw new RuntimeException("Please make sure all prices are set on each plot category before importing plots");
                }
            }

            $uploaded = $request->file('kml_file');
            $kmlPath  = $this->resolveKmlPath($uploaded);

            $reader = new XMLReader();
            if (!$reader->open($kmlPath)) {
                return response()->json(['ok' => false, 'message' => 'Unable to open KML.'], 422);
            }

            $batch = [];
            $batchSize = 400;

            $stats = [
                'processed'    => 0,
                'degenerate'   => 0,
                'deduped'      => 0,
                'categories_created' => 0,
            ];

            $codeCounts = []; // for unique plot_code generation inside file

            // track distinct normalized use_codes seen, and first seen landUse for name
            $useCodeFirstName = []; // normalizedUseCode => first landUse string

            $nsKml = 'http://www.opengis.net/kml/2.2';

            while ($reader->read()) {
                if ($reader->nodeType === XMLReader::ELEMENT && $reader->localName === 'Placemark') {
                    $dom = new DOMDocument('1.0', 'UTF-8');
                    $node = $reader->expand();
                    $domNode = $dom->importNode($node, true);
                    $dom->appendChild($domNode);

                    $xp = new DOMXPath($dom);
                    $xp->registerNamespace('kml', $nsKml);

                    // geometry (only Polygons)
                    $polyNode = $xp->query('//kml:Placemark//kml:Polygon')->item(0);
                    if (!$polyNode) continue;

                    $outerNode = $xp->query('.//kml:outerBoundaryIs//kml:LinearRing/kml:coordinates', $polyNode)->item(0);
                    if (!$outerNode) continue;

                    $outerCoords = self::parseKmlCoordinates($outerNode->textContent);
                    if (count($outerCoords) < 3) { $stats['degenerate']++; continue; }
                    if ($outerCoords[0] != end($outerCoords)) $outerCoords[] = $outerCoords[0];

                    $holes = [];
                    foreach ($xp->query('.//kml:innerBoundaryIs//kml:LinearRing/kml:coordinates', $polyNode) as $holeNode) {
                        $ring = self::parseKmlCoordinates($holeNode->textContent);
                        if (count($ring) >= 3) {
                            if ($ring[0] != end($ring)) $ring[] = $ring[0];
                            $holes[] = $ring;
                        }
                    }

                    $geojson = [
                        'type' => 'Polygon',
                        'coordinates' => array_merge([ $outerCoords ], $holes),
                    ];

                    // centroid
                    [$centLng, $centLat] = self::polygonCentroid($outerCoords);

                    // ExtendedData
                    $ext     = self::extractExtendedData($xp);
                    $plotNoRaw  = self::firstNonEmpty($ext, ['plot_no','plot no','plotno','plot-number','plot_number','plot_numbe','plot']);
                    $landUse = self::firstNonEmpty($ext, ['use','land_use','landuse','landuse_1','land use','purpose']);
                    $useCodeRaw = self::firstNonEmpty($ext, ['usecode','use_code','use code']);
                    $areaRaw = self::firstNonEmpty($ext, ['area','plot_area','plot area','size','plot_size']);

                    // sanitize plot number to digits only (drop any letters/symbols). Keep original in $plotNoRaw.
                    $plotNo = null;
                    if ($plotNoRaw !== null && trim($plotNoRaw) !== '') {
                        // remove everything that is not a digit
                        $digits = preg_replace('/\D+/', '', $plotNoRaw);
                        $plotNo = $digits !== '' ? $digits : null;
                    }

                    // normalize use code for mapping & uniqueness (but keep original raw for storage too)
                    $normUseCode = $useCodeRaw !== null ? self::normalizeUseCode($useCodeRaw) : null;
                    if ($normUseCode && !isset($useCodeFirstName[$normUseCode]) && $landUse) {
                        $useCodeFirstName[$normUseCode] = $landUse;
                    }

                    // optional <name>
                    $nameNode = $xp->query('//kml:Placemark/kml:name')->item(0);
                    $name = $nameNode?->textContent ?: null;

                    // area parsing (decimals preserved) or fallback
                    $sizeSqm = self::parseAreaToSqm($areaRaw);
                    if ($sizeSqm === null) {
                        $sizeSqm = round(self::polygonAreaApproxSqm(array_merge([ $outerCoords ], $holes)), 2);
                    }

                    // plot_code base
                    $baseCode = $plotNo ? self::normalizePlotCode($plotNo)
                        : ($name ? self::normalizePlotCode($name)
                            : self::normalizePlotCode('PLOT-'.($stats['processed']+1)));

                    $plotCode = self::uniqueCodeForBatch($baseCode, $codeCounts, $stats);

                    // build row
                    $batch[] = [
                        'plot_code'     => $plotCode,
                        'plot_no'       => $plotNo,
                        'name'          => $name,
                        'land_use'      => $landUse,
                        'use_code'      => $useCodeRaw,
                        'use_code_norm' => $normUseCode,   // internal helper column for mapping (not stored in DB)
                        'size_sqm'      => $sizeSqm,
                        'geometry'      => json_encode($geojson, JSON_UNESCAPED_UNICODE),
                        'centroid_lat'  => $centLat,
                        'centroid_lng'  => $centLng,
                        'style_hex'     => null,
                        'status'        => 'available',
                        'area_id'       => $request->area_id,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                        'created_by'    => Auth::id(),
                        'updated_by'    => Auth::id(),
                    ];

                    $stats['processed']++;

                    if (count($batch) >= $batchSize) {
                        // create/find categories for this batch and map category_id on rows
                        $created = $this->ensureBatchCategoriesAndMap($batch, $useCodeFirstName, $request->area_id);
                        $stats['categories_created'] += $created;
                        $this->upsertBatch($batch);
                        $batch = [];
                    }
                }
            }

            if ($batch) {
                $created = $this->ensureBatchCategoriesAndMap($batch, $useCodeFirstName, $request->area_id);
                $stats['categories_created'] += $created;
                $this->upsertBatch($batch);
            }

            $reader->close();

            $msg = "Processed {$stats['processed']} polygon(s)";
            if ($stats['degenerate'] > 0) $msg .= ", skipped {$stats['degenerate']} degenerate";
            if ($stats['deduped'] > 0) $msg .= ", de-duplicated {$stats['deduped']}";
            if ($stats['categories_created'] > 0) $msg .= ", created {$stats['categories_created']} new categories";

            return response()->json(['ok' => true, 'message' => $msg . '.']);

        } catch (Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'Import failed: '.$e->getMessage()], 500);
        }
    }

    /**
     * For a given batch, ensure categories for present use_codes exist.
     * Create missing categories (once per distinct normalized code),
     * then set category_id and keep use_code on each row.
     *
     * Returns number of categories created.
     *
     * @param array &$batch
     * @param array $useCodeFirstName   // normalizedUseCode => first landUse
     * @param int   $areaId
     * @return int
     */
    protected function ensureBatchCategoriesAndMap(array &$batch, array $useCodeFirstName, int $areaId): int
    {
        // collect unique normalized use_codes in this batch
        $normCodes = [];
        foreach ($batch as $r) {
            $nc = $r['use_code_norm'] ?? null;
            if ($nc) $normCodes[] = $nc;
        }
        $normCodes = array_values(array_filter(array_unique($normCodes), fn($v) => $v !== ''));

        if (empty($normCodes)) {
            // no use_codes: set category_id null and remove internal helper field
            foreach ($batch as &$r) {
                $r['category_id'] = $r['category_id'] ?? null;
                unset($r['use_code_norm']);
            }
            unset($r);
            return 0;
        }

        // Lookup existing categories by normalized cat_code
        // We assume plot_categories.cat_code stores the same normalized form (uppercase, trimmed)
        $existing = PlotCategory::whereIn('cat_code', $normCodes)->get()->keyBy('cat_code')->toArray();

        // determine missing
        $missing = array_filter($normCodes, fn($c) => !array_key_exists($c, $existing));

        $now = now();
        $toInsert = [];
        foreach ($missing as $code) {
            $name = $useCodeFirstName[$code] ?? $code;
            $toInsert[] = [
                'cat_code'   => $code,
                'name'       => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $createdCount = 0;
        if (!empty($toInsert)) {
            // insert or upsert to avoid duplicates/races
            PlotCategory::upsert($toInsert, ['cat_code'], ['name','updated_at']);
            $createdCount = count($toInsert);
            // reload existing map
            $existing = PlotCategory::whereIn('cat_code', $normCodes)->get()->keyBy('cat_code')->toArray();
        }

        // map: normalized use_code => category_id
        $map = [];
        foreach ($existing as $code => $rec) {
            $map[$code] = $rec['id'];
        }

        // annotate batch rows: set category_id and keep raw use_code
        foreach ($batch as &$r) {
            $nc = $r['use_code_norm'] ?? null;
            if ($nc && isset($map[$nc])) {
                $r['category_id'] = $map[$nc];
            } else {
                $r['category_id'] = null;
            }
            // remove helper
            unset($r['use_code_norm']);
        }
        unset($r);

        return $createdCount;
    }

    /**
     * Upsert batch rows into plots table.
     */
    protected function upsertBatch(array $rows): void
    {
        // IMPORTANT: include 'use_code' in the update columns so it's persisted
        Plot::upsert($rows, ['plot_code'], [
            'plot_no','name','use_code','land_use','size_sqm','geometry','centroid_lat','centroid_lng',
            'style_hex','status','category_id','area_id','created_by','updated_by','updated_at'
        ]);
    }

    // ---------- helpers ----------

    /**
     * Ensure code is unique within this import by suffixing -D2, -D3...
     */
    protected static function uniqueCodeForBatch(string $baseCode, array &$codeCounts, array &$stats): string
    {
        if (!isset($codeCounts[$baseCode])) {
            $codeCounts[$baseCode] = 1;
            return $baseCode;
        }
        $codeCounts[$baseCode] += 1;
        $stats['deduped'] += 1;
        return $baseCode . '-D' . $codeCounts[$baseCode];
    }

    /** Parse "lon,lat[,alt] lon,lat..." to [[lon,lat],...] */
    protected static function parseKmlCoordinates(string $raw): array
    {
        $pairs = preg_split('/\s+/', trim($raw));
        $out = [];
        foreach ($pairs as $p) {
            if ($p === '') continue;
            $bits = explode(',', trim($p));
            if (count($bits) >= 2) $out[] = [(float)$bits[0], (float)$bits[1]];
        }
        return $out;
    }

    /** Polygon centroid (lon,lat) */
    protected static function polygonCentroid(array $coords): array
    {
        $area = 0; $cx = 0; $cy = 0; $n = count($coords);
        for ($i=0; $i<$n-1; $i++) {
            [$x1,$y1] = $coords[$i]; [$x2,$y2] = $coords[$i+1];
            $cross = $x1*$y2 - $x2*$y1;
            $area += $cross; $cx += ($x1 + $x2) * $cross; $cy += ($y1 + $y2) * $cross;
        }
        $area *= 0.5;
        if (abs($area) < 1e-9) {
            $sx=0;$sy=0;$k=0; foreach ($coords as [$x,$y]) { $sx+=$x; $sy+=$y; $k++; }
            return [$sx/max(1,$k), $sy/max(1,$k)];
        }
        return [$cx/(6*$area), $cy/(6*$area)];
    }

    /**
     * Read ExtendedData (both <Data name> and <SchemaData><SimpleData>) into associative array.
     */
    protected static function extractExtendedData(DOMXPath $xp): array
    {
        $out = [];
        foreach ($xp->query('//kml:Placemark/kml:ExtendedData/kml:Data') as $d) {
            $name = strtolower(trim($d->getAttribute('name')));
            $valNode = $xp->query('./kml:value', $d)->item(0);
            $val = $valNode?->textContent ?? '';
            if ($name !== '') $out[$name] = trim($val);
        }
        foreach ($xp->query('//kml:Placemark/kml:ExtendedData/kml:SchemaData/kml:SimpleData') as $sd) {
            $name = strtolower(trim($sd->getAttribute('name')));
            $val = $sd->textContent ?? '';
            if ($name !== '') $out[$name] = trim($val);
        }
        return $out;
    }

    /** first non-empty from bag using multiple candidate keys */
    protected static function firstNonEmpty(array $bag, array $keys): ?string
    {
        foreach ($keys as $k) {
            $k = strtolower($k);
            if (array_key_exists($k, $bag) && trim((string)$bag[$k]) !== '') {
                return trim((string)$bag[$k]);
            }
        }
        $norm = [];
        foreach ($bag as $k=>$v) $norm[strtolower(str_replace([' ','-'], '_', $k))] = $v;
        foreach ($keys as $k) {
            $nk = strtolower(str_replace([' ','-'], '_', $k));
            if (array_key_exists($nk, $norm) && trim((string)$norm[$nk]) !== '') {
                return trim((string)$norm[$nk]);
            }
        }
        return null;
    }

    /** Normalize plot code (uppercase, keep letters/numbers/dash) */
    protected static function normalizePlotCode(string $raw): string
    {
        $canon = Str::upper(trim($raw));
        $canon = preg_replace('/[ _]+/','-', $canon);
        $canon = preg_replace('/[^A-Z0-9\-]/','', $canon);
        return Str::startsWith($canon, 'PLOT-') ? $canon : ('PLOT-'.$canon);
    }

    /** Normalize use_code for storage & matching (uppercase trimmed) */
    protected static function normalizeUseCode(?string $raw): ?string
    {
        if ($raw === null) return null;
        $s = trim((string)$raw);
        if ($s === '') return null;
        // uppercase and remove control/extra spaces; keep punctuation if any (cat_code uniqueness should consider this)
        $s = mb_strtoupper($s, 'UTF-8');
        $s = preg_replace('/\s+/', ' ', $s);
        return $s;
    }

    /**
     * Parse Area as square meters with decimals preserved; ignore stray letters/symbols.
     * Returns float (2 decimals) or null.
     */
    protected static function parseAreaToSqm(?string $raw): ?float
    {
        if ($raw === null) return null;
        $s = trim($raw);
        if ($s === '') return null;

        $s = preg_replace('/[^0-9\.,]+/', '', $s);
        if ($s === '') return null;

        $lastDot   = strrpos($s, '.');
        $lastComma = strrpos($s, ',');

        if ($lastDot !== false && $lastComma !== false) {
            if ($lastDot > $lastComma) {
                $s = str_replace(',', '', $s);
            } else {
                $s = str_replace(array('.', ','), array('', '.'), $s);
            }
        } else {
            if ($lastComma !== false) {
                if (substr_count($s, ',') > 1) {
                    $parts = explode(',', $s);
                    $last  = array_pop($parts);
                    $s = implode('', $parts) . '.' . $last;
                } else {
                    $s = str_replace(',', '.', $s);
                }
            } else {
                $s = str_replace(',', '', $s);
            }
        }

        if (!is_numeric($s)) return null;
        $val = (float) $s;
        if (!is_finite($val) || $val <= 0) return null;
        return round($val, 2);
    }

    /**
     * Resolve KML path; if KMZ, extract first .kml to a temp file.
     *
     * @param UploadedFile $uploaded
     * @return string
     */
    protected function resolveKmlPath(UploadedFile $uploaded): string
    {
        $ext = strtolower($uploaded->getClientOriginalExtension() ?: $uploaded->extension());
        if ($ext !== 'kmz') return $uploaded->getRealPath();

        $zip = new ZipArchive();
        if ($zip->open($uploaded->getRealPath()) !== true) {
            throw new RuntimeException('Failed to open KMZ archive.');
        }

        $kmlIndex = -1;
        for ($i=0; $i<$zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if ($stat && str_ends_with(strtolower($stat['name']), '.kml')) { $kmlIndex = $i; break; }
        }
        if ($kmlIndex === -1) { $zip->close(); throw new RuntimeException('No .kml found inside the KMZ.'); }

        $stream = $zip->getStream($zip->getNameIndex($kmlIndex));
        if (!$stream) { $zip->close(); throw new RuntimeException('Unable to read .kml from KMZ.'); }

        $tmpPath = sys_get_temp_dir().'/'.uniqid('kml_', true).'.kml';
        $out = fopen($tmpPath, 'wb'); stream_copy_to_stream($stream, $out);
        fclose($out); fclose($stream); $zip->close();
        register_shutdown_function(static function() use ($tmpPath) { @unlink($tmpPath); });
        return $tmpPath;
    }

    // ---- fallback area (fast local projection) ----
    private static function polygonAreaApproxSqm(array $rings): float
    {
        if (!$rings) return 0.0;
        $outer = $rings[0];
        $area = self::ringAreaApproxSqm($outer);
        for ($i=1, $iMax = count($rings); $i< $iMax; $i++) $area -= self::ringAreaApproxSqm($rings[$i]);
        return max(0.0, $area);
    }
    private static function ringAreaApproxSqm(array $ring): float
    {
        if (count($ring) < 3) return 0.0;
        if ($ring[0] != end($ring)) $ring[] = $ring[0];

        $R = 6378137.0; // WGS84
        $lat0 = array_sum(array_column($ring, 1)) / count($ring);
        $lat0rad = deg2rad($lat0);

        $area2 = 0.0;
        for ($i=0; $i<count($ring)-1; $i++) {
            [$lon1,$lat1] = $ring[$i]; [$lon2,$lat2] = $ring[$i+1];
            $x1 = $R * deg2rad($lon1) * cos($lat0rad);
            $y1 = $R * deg2rad($lat1);
            $x2 = $R * deg2rad($lon2) * cos($lat0rad);
            $y2 = $R * deg2rad($lat2);
            $area2 += ($x1 * $y2 - $x2 * $y1);
        }
        return abs(0.5 * $area2);
    }
}
