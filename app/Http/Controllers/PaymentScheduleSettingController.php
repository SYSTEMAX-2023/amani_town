<?php

namespace App\Http\Controllers;

use App\Models\PaymentScheduleSetting;
use App\Models\PlotArea;
use Auth;
use Exception;
use Illuminate\Http\Request;

class PaymentScheduleSettingController extends Controller
{
    public function index()
    {
        $areas = PlotArea::all();
        return view('system.pages.settings.payment_schedule_settings', compact('areas'));
    }

    public function show($area)
    {
        $settings = PaymentScheduleSetting::where('area_id', $area)->first();
        return view('system.pages.settings.payment_schedule_setting_fetch', compact('settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area' => ['required','integer','exists:plot_areas,id'],
            'initial_pay_percent' => ['required','numeric','min:1','max:100'],
            'initial_pay_period' => ['required','integer','min:1'],
            'initial_pay_grace_period' => ['nullable','integer','min:0'],
            'installment_period' => ['required','integer','min:1'],
            'installment_grace_period' => ['nullable','integer','min:0'],
        ]);

        try {
            $settings = PaymentScheduleSetting::updateOrCreate(
                [
                    'area_id' => $validated['area']
                ],
                [
                    'initial_pay_percent' => $validated['initial_pay_percent'],
                    'initial_pay_period' => $validated['initial_pay_period'],
                    'initial_pay_grace_period' => $validated['initial_pay_grace_period'] ?? 0,
                    'installment_period' => $validated['installment_period'] ?? 12,
                    'installment_grace_period' => $validated['installment_grace_period'] ?? 0,
                    'created_by ' => Auth::id(),
                    'updated_by ' => Auth::id(),
                ]
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully saved!',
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
