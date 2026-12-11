<?php

namespace App\Http\Controllers;

use App\Models\ContractWitness;
use App\Models\PaymentAccount;
use App\Models\PlotArea;
use Auth;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContractWitnessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $witnesses = ContractWitness::latest()->get();
        $areas = PlotArea::all();
        return view('system.pages.settings.contract_witnesses', compact('witnesses','areas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['string','required','min:3'],
            'phone' => ['string','required','numeric','min_digits:10'],
            'address' => ['string','required','min:3'],
            'category' => ['string','required','in:gov,local'],
            'title' => ['string','required'],
            'ward' => ['string','required'],
            'district' => ['string','required'],
            'region' => ['string','required'],
            'show_on_contract' => ['boolean','required'],
            'area' => ['nullable','integer'],
        ]);

        try {
            ContractWitness::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'category' => $request->category,
                'title' => $request->title,
                'ward' => $request->ward,
                'district' => $request->district,
                'region' => $request->region,
                'show_on_contract' => $request->show_on_contract,
                'area_id' => $request->area ?: null,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => "Operation successfully!",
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

    /**
     * Display the specified resource.
     * @param $id
     * @return mixed
     */
    public function show($id)
    {
        $witness = ContractWitness::with('area')->find($id);
        $areas = PlotArea::all();
        return view('system.pages.settings.load_contract_witness', compact('witness','areas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'witness' => ['integer','required'],
            'name' => ['string','required','min:3'],
            'phone' => ['string','required','numeric','min_digits:10'],
            'address' => ['string','required','min:3'],
            'category' => ['string','required','in:gov,local'],
            'title' => ['string','required'],
            'ward' => ['string','required'],
            'district' => ['string','required'],
            'region' => ['string','required'],
            'show_on_contract' => ['boolean','required'],
            'area' => ['nullable','integer'],
        ]);

        try {
            $witness = ContractWitness::find($request->witness);
            if (!$witness){
                return response()->json([
                    'status' => 'error',
                    'message' => "Witness not found",
                ], 400);
            }

            $witness->name = $request->name;
            $witness->phone = $request->phone;
            $witness->address = $request->address;
            $witness->category = $request->category;
            $witness->title = $request->title;
            $witness->ward = $request->ward;
            $witness->district = $request->district;
            $witness->region = $request->region;
            $witness->show_on_contract = $request->show_on_contract;
            $witness->area_id = $request->area ?: null;
            $witness->save();

            return response()->json([
                'status' => 'success',
                'message' => "Successfully updated!",
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id)
    {
        try {
            $witness = ContractWitness::find($id);
            if (!$witness){
                return response()->json([
                    'status' => 'error',
                    'message' => "Witness not found",
                ], 400);
            }

            $witness->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Successfully deleted",
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }
}
