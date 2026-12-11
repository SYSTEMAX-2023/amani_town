<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Auth;
use Exception;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::all();
        return view('system.pages.settings.payment_methods', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required','string','min:3']
        ]);

        try {
            $method = PaymentMethod::create([
                'name' => $request->name,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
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

    public function show($id)
    {
        $method = PaymentMethod::find($id);
        return view('system.pages.settings.load_payment_methods', compact('method'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required','string','min:3'],
            'method_id' => ['required','int'],
        ]);

        try {
            $method = PaymentMethod::find($request->method_id);
            if(!$method){
                return response()->json([
                    'status' => 'error',
                    'message' => "Data not found",
                ], 400);
            }

            $method->name = $request->name;
            $method->updated_by = Auth::id();
            $method->save();

            return response()->json([
                'status' => 'success',
                'message' => "Successfully updated!",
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

    public function destroy($id)
    {
        try {
            $method = PaymentMethod::find($id);
            if(!$method){
                return response()->json([
                    'status' => 'error',
                    'message' => "Data not found",
                ], 400);
            }

            $method->updated_by = Auth::id();
            $method->save();
            $method->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Successfully deleted!",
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
