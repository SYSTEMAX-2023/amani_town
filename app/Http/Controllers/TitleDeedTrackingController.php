<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Contract;
use App\Models\TitleDeedTracking;
use App\Models\User;
use Auth;
use Exception;
use Illuminate\Http\Request;
use RuntimeException;

class TitleDeedTrackingController extends Controller
{
    public function show($user)
    {
        $history = TitleDeedTracking::with('booking')->where('user_id',$user)->get();
        return view('system.pages.profiles.title_deed_history', compact('history'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking' => ['required','string','exists:bookings,bk_reference'],
            'user' => ['required','integer','exists:users,id'],
            'progress_note' => ['required','string'],
        ]);

        try {
            //make sure the provided booking ref matches the existing
            $booking = Booking::where(['bk_reference'=>$validated['booking']])->first();
            if (!$booking){ throw new RuntimeException('Invalid booking reference'); }

            //check if there is a valid contract before tracking title deeds
            $contract = Contract::where([
                'booking_id' => $booking->id,
                'user_id' => $validated['user'],
                'status' => 'approved',
            ])->first();
            if (!$contract){ throw new RuntimeException('This action is available only when the contract is signed and approved!'); }

            //save
            $history = TitleDeedTracking::create([
                'user_id' => $validated['user'],
                'booking_id' => $booking->id,
                'progress_note' => $validated['progress_note'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            //Notify the user
            $user = User::find($validated['user']);
            $to = $user->email;
            $subject = "Title Deed Progress Note";
            $body = "Hi {$user->fname}, \n{$validated['progress_note']}";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully saved!',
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
