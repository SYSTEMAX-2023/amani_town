<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\PaymentAccount;
use Auth;
use Exception;
use Illuminate\Http\Request;

class PaymentAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accounts = PaymentAccount::latest()->get();
        return view('system.pages.payment_accounts.accounts', compact('accounts'));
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'account_name' => ['string','required','min:3'],
            'account_number' => ['string','nullable'],
            //'swift_code' => ['string','required','min:5'],
            'merchant_name' => ['string','nullable'],
        ]);

        try {
            PaymentAccount::create([
                'account_name' => $request->account_name,
                'account_number' => $request->account_number,
                //'swift_code' => $request->swift_code,
                'merchant_name' => $request->merchant_name,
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

    /**
     * Display the specified resource.
     * @param $id
     * @return mixed
     */
    public function show($id)
    {
        $account = PaymentAccount::find($id);
        return view('system.pages.payment_accounts.load_payment_account', compact('account'));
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'account_name' => ['string','required','min:3'],
            'account_number' => ['string','nullable'],
            //'swift_code' => ['string','required','min:5'],
            'merchant_name' => ['string','nullable'],
        ]);

        try {
            $account = PaymentAccount::find($request->account);
            if (!$account){
                return response()->json([
                    'status' => 'error',
                    'message' => "Account not found",
                ], 400);
            }

            $account->account_name = $request->account_name;
            $account->account_number = $request->account_number;
            //$account->swift_code = $request->swift_code;
            $account->merchant_name = $request->merchant_name;
            $account->save();

            return response()->json([
                'status' => 'success',
                'message' => "Successfully saved",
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
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $account = PaymentAccount::find($id);
            if (!$account){
                return response()->json([
                    'status' => 'error',
                    'message' => "Account not found",
                ], 400);
            }

            $account->delete();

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
