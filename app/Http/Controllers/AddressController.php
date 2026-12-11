<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Region;
use App\Models\Ward;
use Exception;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function regions(){
        try {
            $regions = Region::all();
            return response()->json([
                'status' => 'success',
                'message' => 'Successfully fetched regions',
                'data' => $regions
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function regionDistricts($region){
        try {
            $districts = District::where('region_id', $region)->get();
            return response()->json([
                'status' => 'success',
                'message' => 'Successfully fetched districts',
                'data' => $districts
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function districtWards($district){
        try {
            $wards = Ward::where('district_code', $district)->get();
            return response()->json([
                'status' => 'success',
                'message' => 'Successfully fetched wards',
                'data' => $wards
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }
}
