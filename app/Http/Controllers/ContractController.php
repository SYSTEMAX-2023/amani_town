<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Contract;
use App\Models\ContractWitness;
use App\Models\PaymentSchedule;
use App\Models\Plot;
use App\Models\PricingStructure;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ContractController extends Controller
{
    /**
     * List contracts
     */
    public function index()
    {
        $contracts = Contract::with('booking')->orderByRaw("status = 'pending' DESC")->orderBy('updated_at', 'DESC')->get();
        return view('system.pages.contracts.list', compact('contracts'));
    }

    /**
     * store contract
     * @param Request $request
     * @return JsonResponse|null
     */
    public function store(Request $request): ?JsonResponse
    {
        $request->validate([
            'attachment' => ['required','file', 'mimes:pdf'],
            'booking' => ['required','numeric']
        ]);

        try {
            $path = $request->file('attachment')->store('contracts','public');
            $contract = Contract::where(['booking_id'=>$request->booking])->first();
            $desc = null;
            if ($contract && $contract->description){ $desc = $contract->description.' (re-uploaded)'; }

            if ($contract){
                $oldPath = $contract->signed_attachment;
                Storage::delete($oldPath);

                $contract->status = 'pending';
                $contract->description = $desc;
                $contract->signed_attachment = $path;
                $contract->save();
            }else{
                $booking = Booking::find($request->booking);
                Contract::create([
                    'booking_id' => $request->booking,
                    'user_id' => $booking->user_id,
                    'status' => 'pending',
                    'signed_attachment' => $path,
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Contract successfully uploaded!',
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
     * List Custom contracts
     */
    public function customContracts()
    {
        $user = Auth::user();
        $bookings = Booking::with(['bookingPlot','bookingPayments','bookingContract','schedules'])->where(['user_id'=>$user->id, 'status'=>'approved'])->latest()->get();
        return view('system.pages.contracts.custom_contracts', compact('bookings'));
    }

    /**
     * Show upload contract form
     * @param $bookingId
     * @return mixed
     */
    public function uploadContractForm($bookingId)
    {
        return view('system.pages.contracts.upload_contract_form', compact('bookingId'));
    }

    /**
     * Download contract
     * @param $bookingId
     * @return mixed
     */
    public function downloadContract($bookingId)
    {
        $booking = Booking::with('bookingUser.nextOfKins')->find($bookingId);
        $plot = Plot::with('plotArea')->find($booking->plot_id);
        $schedules = PaymentSchedule::where(['booking_id' => $bookingId, 'plot_id' => $plot->id])->get();
        //$priceStructure = PriceStructure::first();
        $priceStructure = PricingStructure::where([
            'category_id' => $plot->category_id,
            'area_id' => $plot->area_id,
        ])->first();
        $startDate = PaymentSchedule::where(['booking_id' => $bookingId, 'plot_id' => $plot->id])->orderBy('period_number', 'desc')->first();
        $govWitness = ContractWitness::with('area')->where(['category'=>'gov','show_on_contract'=>1,'area_id'=>$plot->area_id])->first();
        $localWitness = ContractWitness::where(['category'=>'local','show_on_contract'=>1])->limit(3)->get();
        $owner = Company::first();

        // Check if download is requested
        if (request()->has('download') && request()->download === 'pdf') {
            $pdf = Pdf::loadView('system.pages.contracts.contract-template', compact('schedules', 'booking', 'plot','priceStructure','startDate','govWitness','localWitness','owner'))
                //->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => true,        // allows http(s) if you really need it
                    //'chroot'               => public_path()// lock to /public so local paths resolve
                ]);

            return $pdf->download('Contract-' . $booking->bk_reference . '.pdf');
        }

        return view('system.pages.contracts.contract-template', compact('schedules','booking','plot','priceStructure','startDate','govWitness','localWitness','owner'));
    }

    /**
     * show approve contract form
     * @param $contractId
     * @return mixed
     */
    public function showApproveContract($contractId)
    {
        return view('system.pages.contracts.approve_contract', compact('contractId'));
    }

    /**
     * Approve Contract
     * @param Request $request
     * @return JsonResponse
     */
    public function approveContract(Request $request): ?JsonResponse
    {
        $data = $request->validate([
            'contract' => ['required', 'integer'],
            'approval_note' => ['required', 'string']
        ]);

        try {
            $contract = Contract::with('booking','user')->find($data['contract']);
            if (!$contract){ throw new RuntimeException('Contract not found'); }

            $schedule = PaymentSchedule::latest('created_at')->where(['booking_id'=>$contract->booking_id])->first();
            $startDate = date('Y-m-d', strtotime($schedule->fully_paid_at));

            $contract->description = $data['approval_note'];
            $contract->status = 'approved';
            $contract->start_date = $startDate;
            $contract->save();

            //notify customer
            $to = @$contract->user->email;
            $subject = "Contract Approved";
            $body = "Hi {$contract->user->fname}, \nYour contract with booking reference {$contract->booking->bk_reference} has been approved.";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => "Successfully approved"
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * @param $contractId
     * @return mixed
     */
    public function showRejectContract($contractId)
    {
        return view('system.pages.contracts.reject_contract', compact('contractId'));
    }

    public function rejectContract(Request $request)
    {
        $data = $request->validate([
            'contract' => ['required', 'integer'],
            'reject_note' => ['required', 'string']
        ]);

        try {
            $contract = Contract::with('booking','user')->find($data['contract']);
            if (!$contract){ throw new RuntimeException('Contract not found'); }

            $contract->description = $data['reject_note'];
            $contract->status = 'rejected';
            $contract->save();

            //notify customer
            $to = @$contract->user->email;
            $subject = "Contract Rejected";
            $body = "Hi {$contract->user->fname}, \nYour contract with booking reference {$contract->booking->bk_reference} has been rejected with reason - {$data['reject_note']}.";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => "Successfully updated"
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
