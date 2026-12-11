<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Auth;
use Exception;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accounts = BankAccount::all();
        return view('system.pages.settings.bank_accounts', compact('accounts'));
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
            'account_number' => ['string','required','min:5'],
            'swift_code' => ['string','required','min:5'],
            'bank_name' => ['string','required','min:3'],
        ]);

        try {
            BankAccount::create([
                'account_name' => $request->account_name,
                'account_number' => $request->account_number,
                'swift_code' => $request->swift_code,
                'bank_name' => $request->bank_name,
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
        $account = BankAccount::find($id);
        return view('system.pages.settings.load_bank_account', compact('account'));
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
     */
    public function update(Request $request)
    {
        $request->validate([
            'account_name' => ['string','required','min:3'],
            'account_number' => ['string','required','min:5'],
            'swift_code' => ['string','required','min:5'],
            'bank_name' => ['string','required','min:3'],
        ]);

        try {
            $account = BankAccount::find($request->account);
            if (!$account){
                return response()->json([
                    'status' => 'error',
                    'message' => "Account not found",
                ], 400);
            }

            $account->account_name = $request->account_name;
            $account->account_number = $request->account_number;
            $account->swift_code = $request->swift_code;
            $account->bank_name = $request->bank_name;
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
            $account = BankAccount::find($id);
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
