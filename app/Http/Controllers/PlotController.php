<?php

namespace App\Http\Controllers;

use App\Models\ApplicationFee;
use App\Models\Booking;
use App\Models\PaymentScheduleSetting;
use App\Models\Plot;
use App\Models\PlotArea;
use App\Models\PricingStructure;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class PlotController extends Controller
{
    //view area map
    public function areaMap($areaId)
    {
        //$plotArea = PlotArea::find($id);
        $areas = PlotArea::all();
        $landUses = Plot::select('land_use','use_code')->distinct()->get();
        $applicationFee = ApplicationFee::first();
        return view('system.pages.area_map', compact('areaId','areas','landUses','applicationFee'));
    }

    public function importPlots($area)
    {
        $plotArea = PlotArea::find($area);
        return view('system.pages.plots.upload', compact('plotArea'));
    }

    public function geojson(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $landUse = $request->query('land_use');
        $plotId = $request->query('plot');
        $area = $request->query('area');
        $q = Plot::query();
        if ($status) $q->where(['status' => $status, 'area_id'=>$area]);
        if ($landUse) $q->where(['use_code' => $landUse, 'area_id'=>$area]);
        if ($plotId) $q->where(['id' => $plotId, 'area_id'=>$area]);

        $plots = $q->select(['id','plot_code','plot_no','name','geometry','category_id','area_id','for_sale',
            'centroid_lat','centroid_lng','status','size_sqm','land_use','use_code'])->where(['area_id'=>$area,'show_on_map'=>1])->get();

        $features = $plots->map(function($p){
            $price = PricingStructure::where(['category_id' => $p->category_id, 'area_id'=>$p->area_id])->first();
            $scheduleSetting = PaymentScheduleSetting::where(['area_id'=>$p->area_id])->first();

            $plotPrice = 0.0;
            $initialPayPercent = $scheduleSetting->initial_pay_percent ?? 0.0;
            $initialPayAmount = 0.0;
            if ($price && $price->sqm_price && $p->size_sqm){
                $plotPrice = round($price->sqm_price * (float)$p->size_sqm, 2);
            }

            if ($initialPayPercent > 0){
                $initialPayAmount = round(($initialPayPercent / 100.0) * $plotPrice, 2);
            }

            return [
                'type' => 'Feature',
                'properties' => [
                    'id'        => $p->id,
                    'plot_code' => $p->plot_code,
                    'plot_no'   => $p->plot_no,
                    'name'      => $p->name,
                    'status'    => $p->status,
                    'size_sqm'  => $p->size_sqm,
                    'land_use'  => $p->land_use,
                    'use_code'  => $p->use_code,
                    'for_sale'  => $p->for_sale,
                    'price'  => $plotPrice,
                    'initial_amount'  => $initialPayAmount,
                ],
                'geometry' => $p->geometry,
            ];
        });

        return response()->json(['type' => 'FeatureCollection', 'features' => $features]);
    }

    public function showEditPlotForm($plotId)
    {
        $plot = Plot::with('booking')->find($plotId);
        return view('system.pages.plots.edit_plot_form', compact('plot'));
    }

    public function updatePlot(Request $request): ?JsonResponse
    {
        $request->validate([
            'plot' => ['required', 'integer'],
            'area' => ['required', 'numeric','min:1'],
            'plot_no' => ['required', 'integer','min:1'],
            'boundary_west' => ['nullable', 'string'],
            'boundary_east' => ['nullable', 'string'],
            'boundary_north' => ['nullable', 'string'],
            'boundary_south' => ['nullable', 'string'],
            'size_west' => ['nullable', 'string'],
            'size_east' => ['nullable', 'string'],
            'size_north' => ['nullable', 'string'],
            'size_south' => ['nullable', 'string'],
            'for_sale' => ['required'],
            'show_on_map' => ['required'],
        ]);

        try {
            DB::beginTransaction();
            $plot = Plot::find($request->plot);
            if (!$plot){ throw new RuntimeException('Plot not found'); }

            $plot->size_sqm = $request->area;
            $plot->plot_no = $request->plot_no;
            $plot->boundary_west = $request->boundary_west ?? null;
            $plot->boundary_east = $request->boundary_east ?? null;
            $plot->boundary_north = $request->boundary_north ?? null;
            $plot->boundary_south = $request->boundary_south ?? null;
            $plot->size_west = $request->size_west ?? null;
            $plot->size_east = $request->size_east ?? null;
            $plot->size_north = $request->size_north ?? null;
            $plot->size_south = $request->size_south ?? null;
            $plot->for_sale = $request->for_sale ?? 1;
            $plot->show_on_map = $request->show_on_map ?? 1;
            $plot->save();
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully Updated!',
            ], 200);
        }
        catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function reservePlot($plotId): ?JsonResponse
    {
        try {
            $plot = Plot::find($plotId);
            if (!$plot){ throw new RuntimeException('Plot not found'); }

            //skip if the plot is already booked, or on agreement
            if ($plot->status === 'booked' || $plot->status === 'agreement')
            {
                throw new RuntimeException('Only plots with status available can be reserved!');
            }

            $plot->status = 'reserved';
            $plot->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully Reserved!',
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed {$e->getMessage()}"
            ], 500);
        }
    }

    public function unReservePlot($plotId): ?JsonResponse
    {
        try {
            $plot = Plot::find($plotId);
            if (!$plot){ throw new RuntimeException('Plot not found'); }

            //skip if the plot is found on a pending or approved booking
            $booking = Booking::where(['plot_id'=>$plot->id])->whereIn('status', ['pending','approved'])->first();
            if ($booking){ throw new RuntimeException('A booking with this plot is found and need to processed first!'); }

            //skip if the plot is not for sale
            if (! $plot->for_sale){ throw new RuntimeException('this plot is not for sale'); }

            $plot->status = 'available';
            $plot->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully Updated!'
            ]);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * @throws Throwable
     */
    public function bulk(Request $request): JsonResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['reserve','available','delete'])],
            'ids'    => ['required','array','min:1'],
            'ids.*'  => ['integer','distinct','exists:plots,id'],
        ]);

        $ids    = $data['ids'];
        $action = $data['action'];

        $affected    = 0;
        $skipped     = 0;
        $skippedIds  = [];   // optional: to show which were skipped

        DB::transaction(static function () use ($action, $ids, &$affected, &$skipped, &$skippedIds) {

            if ($action === 'reserve') {
                // skip plots that are already booked or on agreement
                $affected = Plot::whereIn('id', $ids)
                    ->whereNotIn('status', ['booked','agreement'])
                    ->update(['status' => 'reserved']);

                $skipped = count($ids) - $affected;
                return;
            }

            if ($action === 'available') {
                // 1) Find plots that must be skipped because of booking(s) in pending/approved
                $blockedIds = Booking::whereIn('plot_id', $ids)
                    ->whereIn('status', ['pending','approved'])
                    ->pluck('plot_id')
                    ->unique()
                    ->values()
                    ->all();

                $eligibleIds = array_values(array_diff($ids, $blockedIds));

                // 2) Update only eligible plots, and still prevent changing booked/agreement
                if (!empty($eligibleIds)) {
                    $affected = Plot::whereIn('id', $eligibleIds)
                        ->whereNotIn('status', ['booked','agreement'])
                        ->where(['for_sale' => 1])
                        ->update(['status' => 'available']);
                } else {
                    $affected = 0;
                }

                // Collect skipped IDs for clarity (blocked + those that didn't update due to status/being already available)
                $skippedIds = $blockedIds;

                // Optionally also add non-updated eligible IDs (e.g., already 'available' or forbidden statuses)
                // We can compute which of the eligible were not affected:
                if (!empty($eligibleIds)) {
                    $actuallyUpdatedIds = Plot::whereIn('id', $eligibleIds)
                        ->where('status', 'available') // state *after* update
                        ->pluck('id')
                        ->all();

                    // any eligible id not in actuallyUpdatedIds is "skipped" (e.g., already 'available' beforehand or filtered out)
                    $skippedIds = array_values(array_unique(array_merge(
                        $skippedIds,
                        array_diff($eligibleIds, $actuallyUpdatedIds)
                    )));
                }

                $skipped = count($ids) - $affected;
            }

            // if ($action === 'delete') {
            //     $affected = Plot::whereIn('id', $ids)->delete();
            //     $skipped  = count($ids) - $affected;
            // }
        });

        $messages = [
            'reserve'   => "Reserved {$affected} plot(s)".($skipped ? " ({$skipped} skipped)" : ''),
            'available' => "Set {$affected} plot(s) as available".($skipped ? " ({$skipped} skipped)" : ''),
            'delete'    => "Deleted {$affected} plot(s)".($skipped ? " ({$skipped} skipped)" : ''),
        ];

        return response()->json([
            'ok'        => true,
            'action'    => $action,
            'affected'  => $affected,
            'skipped'   => $skipped,
            'skipped_ids' => $skippedIds, // optional: helpful in the UI
            'message'   => $messages[$action] ?? 'OK',
        ]);
    }

    public function ajaxList(Request $request): JsonResponse
    {
        $q = $request->get('q', '');
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 25;

        $query = Plot::query();

        if ($q !== '') {
            $query->where('plot_no', 'like', "{$q}%")
                ->orderByRaw("
                  CASE
                      WHEN plot_no = ? THEN 0
                      WHEN plot_no LIKE ? THEN 1
                      ELSE 2
                  END,
                  CAST(plot_no AS UNSIGNED) ASC
              ", [$q, "{$q}%"]);
        } else {
            $query->orderByRaw("CAST(plot_no AS UNSIGNED) ASC");
        }

        $total = $query->count();

        $plots = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $results = $plots->map(fn ($p) => [
            'id' => $p->id,
            'text' => $p->plot_no,
        ]);

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => ($page * $perPage) < $total
            ],
        ]);
    }
}
