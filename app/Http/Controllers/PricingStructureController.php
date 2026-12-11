<?php

namespace App\Http\Controllers;

use App\Models\ApplicationFee;
use App\Models\PlotArea;
use App\Models\PlotCategory;
use App\Models\PriceStructure;
use App\Models\PricingStructure;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;

class PricingStructureController extends Controller
{
    public function index()
    {
        $applicationFee = ApplicationFee::first();
        $plotAreas = PlotArea::whereIn('status', ['active'])->get();
        return view('system.pages.settings.prices', compact('applicationFee', 'plotAreas'));
    }

    public function fetchPrices($areaId)
    {
        $categories = PlotCategory::all();
        return view('system.pages.settings.prices_fetch', compact('categories','areaId'));
    }

    public function storeAppFee(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required','numeric']
        ]);

        try {
            DB::beginTransaction();
            $appFee = ApplicationFee::first();
            if ($appFee){
                $appFee->amount = $validated['amount'];
                $appFee->updated_by = Auth::id();
                $appFee->save();
            }else{
                ApplicationFee::create([
                    'amount' => $validated['amount'],
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id()
                ]);
            }
            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Successfully saved!",
            ], 200);
        }
        catch (Exception $e)
        {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }

    public function storeCategoryPrices(Request $request)
    {
        try {
            $data = $request->input('prices');
            $area = $request->input('area');

            // Prepare validation rules
            $rules = [];
            foreach ($data as $categoryId => $priceData) {
                $rules["prices.$categoryId.amount"] = ['required', 'numeric'];
            }

            $validated = $request->validate($rules);

            foreach ($data as $categoryId => $priceData) {
                PricingStructure::updateOrCreate(
                    [
                        'category_id' => $categoryId,
                        'area_id' => $area,
                    ],
                    [
                        'sqm_price' => $priceData['amount'],
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]
                );
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Prices successfully updated',
            ], 200);
        }
        catch (Exception $e)
        {
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }
}
