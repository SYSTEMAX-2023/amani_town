<?php
namespace App\Http\Controllers;

use App\Models\MapLayer;
use App\Models\PlotArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DOMDocument;
use DOMXPath;
use RuntimeException;
use ZipArchive;

class MapLayerController extends Controller
{
    public function index()
    {
        $areas = PlotArea::all();
        return view('system.pages.plots.layers.upload_layer', compact('areas'));
    }

    /**
     * Upload a KML/KMZ and save as a map layer for an area.
     * Expects: area_id, layer_type (string), name (optional), z_index (int optional)
     * Optional: style JSON (or we'll fill defaults based on layer_type)
     */
    public function store(Request $request)
    {
        $request->validate([
            'kml_file' => ['required','file'],
            'area_id'  => ['required','integer'],
            'layer_type' => ['required','string'],
        ]);

        $uploaded = $request->file('kml_file');
        $kmlPath  = $this->resolveKmlPath($uploaded);

        $contents = file_get_contents($kmlPath);
        if ($contents === false) {
            return response()->json(['ok'=>false,'message'=>'Unable to read file'], 422);
        }

        $geojson = $this->kmlStringToGeoJson($contents);

        // default style per layer_type if not provided
        $style = $request->input('style', null);
        if (!$style) {
            $style = $this->defaultStyleFor($request->input('layer_type'));
        }

        $layer = MapLayer::create([
            'area_id'    => $request->area_id,
            'name'       => $request->input('name') ?? $uploaded->getClientOriginalName(),
            'layer_type' => $request->input('layer_type'),
            'geojson'    => $geojson,
            'style'      => $style,
            'z_index'    => (int) $request->input('z_index', 0),
            'interactive'=> (bool) $request->input('interactive', false),
            'created_by' => Auth::id(),
        ]);

        return response()->json(['ok'=>true,'layer_id'=>$layer->id,'message'=>'Layer saved']);
    }

    /**
     * Return all layers for an area as a single FeatureCollection array,
     * ordered by z_index ascending (lowest first).
     * Route: GET /layers/area/{area_id}.json
     */
    public function layersForArea(int $areaId)
    {
        $layers = MapLayer::where('area_id', $areaId)->orderBy('z_index')->get();

        // return as list of layer objects (each contains geojson + style + interactive + layer_type)
        $out = $layers->map(fn($l) => [
            'id' => $l->id,
            'name' => $l->name,
            'layer_type' => $l->layer_type,
            'geojson' => $l->geojson,
            'style' => $l->style,
            'interactive' => $l->interactive,
            'z_index' => (int)$l->z_index,
        ]);

        return response()->json(['ok'=>true,'layers'=>$out]);
    }

    // -------------------- Helpers --------------------

    protected function defaultStyleFor(string $layerType): array
    {
        $defaults = [
            'road' => ['fill' => '#000000', 'color' => '#000000', 'weight' => 1, 'fillOpacity' => 1, 'interactive' => false],
            'centerline' => ['fill' => null, 'color' => '#FFFFFF', 'weight' => 3, 'dashArray' => null, 'interactive' => false],
            'plots' => ['fill' => null, 'color' => '#27ae60', 'weight' => 1, 'fillOpacity' => 0.5, 'interactive' => true],
            'default' => ['fill' => null, 'color' => '#333333', 'weight' => 1, 'interactive' => false]
        ];
        return $defaults[$layerType] ?? $defaults['default'];
    }

    /**
     * Convert KML content string into GeoJSON FeatureCollection (limited parser for Polygons/LineStrings).
     * Returns array: ['type'=>'FeatureCollection','features'=>[...]]
     */
    protected function kmlStringToGeoJson(string $kml): array
    {
        $doc = new DOMDocument();
        @$doc->loadXML($kml);
        $xp = new DOMXPath($doc);
        $xp->registerNamespace('kml', 'http://www.opengis.net/kml/2.2');

        $features = [];

        // Polygons
        foreach ($xp->query('//kml:Polygon') as $polyNode) {
            $outerNode = $xp->query('.//kml:outerBoundaryIs//kml:LinearRing/kml:coordinates', $polyNode)->item(0);
            if (!$outerNode) continue;
            $outer = $this->parseKmlCoordinates($outerNode->textContent);
            $holes = [];
            foreach ($xp->query('.//kml:innerBoundaryIs//kml:LinearRing/kml:coordinates', $polyNode) as $holeNode) {
                $holes[] = $this->parseKmlCoordinates($holeNode->textContent);
            }
            $features[] = [
                'type' => 'Feature',
                'properties' => new \stdClass(),
                'geometry' => ['type'=>'Polygon','coordinates'=>array_merge([$outer], $holes)],
            ];
        }

        // LineStrings
        foreach ($xp->query('//kml:LineString') as $ls) {
            $coordNode = $xp->query('.//kml:coordinates', $ls)->item(0);
            if (!$coordNode) continue;
            $line = $this->parseKmlCoordinates($coordNode->textContent);
            $features[] = [
                'type' => 'Feature',
                'properties' => new \stdClass(),
                'geometry' => ['type'=>'LineString','coordinates'=>$line],
            ];
        }

        // If no features found, try Placemark-level geometry (safe fallback)
        if (empty($features)) {
            foreach ($xp->query('//kml:Placemark') as $pm) {
                $poly = $xp->query('.//kml:Polygon', $pm)->item(0);
                if ($poly) {
                    $outerNode = $xp->query('.//kml:outerBoundaryIs//kml:LinearRing/kml:coordinates', $poly)->item(0);
                    if ($outerNode) {
                        $outer = $this->parseKmlCoordinates($outerNode->textContent);
                        $holes = [];
                        foreach ($xp->query('.//kml:innerBoundaryIs//kml:LinearRing/kml:coordinates', $poly) as $holeNode) {
                            $holes[] = $this->parseKmlCoordinates($holeNode->textContent);
                        }
                        $features[] = ['type'=>'Feature','properties'=>new \stdClass(),'geometry'=>['type'=>'Polygon','coordinates'=>array_merge([$outer], $holes)]];
                    }
                    continue;
                }
                $lineNode = $xp->query('.//kml:LineString//kml:coordinates', $pm)->item(0);
                if ($lineNode) {
                    $line = $this->parseKmlCoordinates($lineNode->textContent);
                    $features[] = ['type'=>'Feature','properties'=>new \stdClass(),'geometry'=>['type'=>'LineString','coordinates'=>$line]];
                }
            }
        }

        return ['type'=>'FeatureCollection','features'=>$features];
    }

    protected function parseKmlCoordinates(string $raw): array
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

    /**
     * Accepts uploaded KML or KMZ and returns a filesystem path to a temporary .kml
     */
    protected function resolveKmlPath($uploaded): string
    {
        $ext = strtolower($uploaded->getClientOriginalExtension() ?: $uploaded->extension());
        if ($ext !== 'kmz') return $uploaded->getRealPath();

        $zip = new ZipArchive();
        if ($zip->open($uploaded->getRealPath()) !== true) throw new RuntimeException('Failed to open KMZ');
        $kmlIndex = -1;
        for ($i=0; $i<$zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if ($stat && str_ends_with(strtolower($stat['name']), '.kml')) { $kmlIndex = $i; break; }
        }
        if ($kmlIndex === -1) { $zip->close(); throw new RuntimeException('No .kml inside KMZ'); }
        $stream = $zip->getStream($zip->getNameIndex($kmlIndex));
        if (!$stream) { $zip->close(); throw new RuntimeException('Unable to read KMZ .kml'); }
        $tmpPath = sys_get_temp_dir().'/'.uniqid('kml_', true).'.kml';
        $out = fopen($tmpPath, 'wb'); stream_copy_to_stream($stream, $out); fclose($out); fclose($stream); $zip->close();
        register_shutdown_function(function() use($tmpPath){ @unlink($tmpPath); });
        return $tmpPath;
    }
}
