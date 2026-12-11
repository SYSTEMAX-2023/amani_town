<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Contract;
use App\Models\NextOfKin;
use App\Models\Payment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Storage;

class CustomerController extends Controller
{
    public function profile($id)
    {
        $customerId = base64_decode($id);
        $customer = User::with(['booking' => function($q){
            $q->orderByRaw("status = 'pending' DESC");
            $q->orderByDesc('created_at');
        }])->find($customerId);

        $payments = Payment::with(['allocations','booking','plot','customer'])
            ->where('user_id', $customerId)
            ->orderByRaw("status = 'pending' DESC")
            ->orderBy('updated_at', 'DESC')
            ->get();

        $bookings = Booking::with(['bookingPlot','bookingPayments','bookingContract','schedules'])->where(['user_id'=>$customerId, 'status'=>'approved'])->latest()->get();


        return view('system.pages.profiles.index', compact('customer','payments','bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fname' => ['required','string','min:2'],
            'lname' => ['required','string','min:2'],
            'email' => ['required','string','email', 'unique:users,email'],
            'phone' => ['required','numeric','min_digits:10', 'max_digits:10'],
            'address' => ['required','string'],
            'region' => ['required','string'],
            'district' => ['required','string'],
            'ward' => ['required','string'],
            'nin' => ['required','numeric','min_digits:20', 'max_digits:20'],
            'id_attachment' => ['nullable','file','mimes:png,jpg,jpeg,pdf,svg'],
            'nok_name' => ['required','string','min:4'],
            'nok_phone' => ['required','numeric','min_digits:10', 'max_digits:10'],
            'nok_email' => ['nullable','string','email'],
            'nok_address' => ['required','string'],
            'nok2_name' => ['required','string','min:4'],
            'nok2_phone' => ['required','numeric','min_digits:10', 'max_digits:10'],
            'nok2_email' => ['nullable','string','email'],
            'nok2_address' => ['required','string'],
        ], [
            'fname.required' => 'Applicant first name is required',
            'fname.min' => 'Applicant first name should have at least 2 characters',
            'fname.string' => 'Applicant first name should only contain text',
            'lname.required' => 'Applicant last name is required',
            'lname.min' => 'Applicant last name should have at least 2 characters',
            'lname.string' => 'Applicant last name should only contain text',
            'email.required' => 'Applicant email is required',
            'address.required' => 'Applicant address is required',
            'email.email' => 'Applicant email is invalid',
            'phone.required' => 'Applicant phone number is required',
            'phone.numeric' => 'Applicant phone number is invalid',
            'phone.min_digits' => 'Applicant phone number should have 10 digits',
            'phone.max_digits' => 'Applicant phone number should have 10 digits',
            'nin.required' => 'Applicant NIDA number is required',
            'nin.numeric' => 'Applicant NIDA number is invalid',
            'nin.min_digits' => 'Applicant NIDA number should have 20 digits',
            'nin.max_digits' => 'Applicant NIDA number should have 20 digits',
            'id_attachment.mimes' => 'Only .png,jpg,pdf,jpeg formats allowed on ID attachment',
            'nok_name.required' => 'First next of kin name is required',
            'nok_name.min' => 'First next of kin name should have at least 4 characters',
            'nok_phone.required' => 'First next of kin phone number is required',
            'nok_phone.numeric' => 'First next of kin phone number is invalid',
            'nok_phone.min_digits' => 'First next of kin phone number should have 10 digits',
            'nok_phone.max_digits' => 'First next of kin phone number should have 10 digits',
            'nok_address.required' => 'First next of kin address is required',
            'nok2_name.required' => 'Second next of kin name is required',
            'nok2_name.min' => 'Second next of kin name should have at least 4 characters',
            'nok2_phone.required' => 'Second next of kin phone number is required',
            'nok2_phone.numeric' => 'Second next of kin phone number is invalid',
            'nok2_phone.min_digits' => 'Second next of kin phone number should have 10 digits',
            'nok2_phone.max_digits' => 'Second next of kin phone number should have 10 digits',
            'nok2_address.required' => 'Second next of kin address is required',
        ]);

        $code = strtoupper(Str::random(6));
        $IdPath = null;

        try {
            DB::beginTransaction();
            // Handle ID attachment Upload

            if ($request->hasFile('id_attachment')) {
                $IdPath = $request->file('id_attachment')->store('attachments', 'public');
            }

            //Save user details
            $user = new User();
            $user->fname = $request->fname;
            $user->lname = $request->lname;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->region = $request->region;
            $user->district = $request->district;
            $user->ward = $request->ward;
            $user->nida_number = $request->nin;
            $user->id_attachment = $IdPath;
            $user->password = $code;
            $user->verified = 'yes';
            $user->user_type = 'customer';
            $user->status = 'active';
            $user->save();

            //First Next of Kin details
            $nextOfKin = new NextOfKin();
            $nextOfKin->name = $request->nok_name;
            $nextOfKin->relation = $request->nok_relation;
            $nextOfKin->phone = $request->nok_phone;
            $nextOfKin->email = $request->nok_email;
            $nextOfKin->address = $request->nok_address;
            $nextOfKin->user_id = $user->id;
            $nextOfKin->save();

            //Second Next of Kin details
            $nextOfKin2 = new NextOfKin();
            $nextOfKin2->name = $request->nok2_name;
            $nextOfKin2->relation = $request->nok2_relation;
            $nextOfKin2->phone = $request->nok2_phone;
            $nextOfKin2->email = $request->nok2_email;
            $nextOfKin2->address = $request->nok2_address;
            $nextOfKin2->user_id = $user->id;
            $nextOfKin2->save();

            //notify customer on registration
            $to = $request->email;
            $subject = 'Registration';
            $body = "Hi {$user->fname},\nYou have been registered to Genenter Plot Booking System.\nPlease use your email ({$user->email}) and {$code} as password to login to your account.\nLogin link ".url('login');
            $sendEmail = sendEmail($to, $subject, $body);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully registered!',
            ], 200);

        } catch (Exception $e) {
            DB::rollBack();

            // cleanup the newly stored file if it exists but DB failed
            if ($IdPath && Storage::disk('public')->exists($IdPath)) {
                Storage::disk('public')->delete($IdPath);
            }

            return response()->json([
                'status', 'error',
                'message', "Operation Failed: {$e->getMessage()}",
            ], 500);
        }
    }

    public function update(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'user'          => ['required','integer','exists:users,id'],
            'fname'         => ['required','string','min:2'],
            'lname'         => ['required','string','min:2'],
            'email'         => [
                'required','email',
                Rule::unique('users','email')->ignore($request->user)
            ],
            'phone'         => ['required','string','regex:/^\d{10}$/'],
            'address'       => ['required','string'],
            'region'        => ['required','string'],
            'district'      => ['required','string'],
            'ward'          => ['required','string'],
            'nin'           => ['required','string','regex:/^\d{20}$/'],
            'id_attachment' => ['nullable','file','mimes:png,jpg,jpeg,pdf','max:5120'], //size cap 5MB
        ], [
            'fname.required'      => 'Applicant first name is required',
            'fname.min'           => 'Applicant first name should have at least 2 characters',
            'lname.required'      => 'Applicant last name is required',
            'lname.min'           => 'Applicant last name should have at least 2 characters',
            'email.required'      => 'Applicant email is required',
            'email.email'         => 'Applicant email is invalid',
            'phone.required'      => 'Applicant phone number is required',
            'phone.regex'         => 'Applicant phone number should have exactly 10 digits',
            'nin.required'        => 'Applicant NIDA number is required',
            'nin.regex'           => 'Applicant NIDA number should have exactly 20 digits',
            'id_attachment.mimes' => 'Only .png, .jpg, .jpeg, .pdf formats are allowed for the ID attachment',
        ]);

        $newPath = null;

        try {
            DB::beginTransaction();

            $user = User::find($validated['user']);
            if (!$user) {
                throw new RuntimeException('Customer not found');
            }

            $oldPath = $user->id_attachment;

            // Handle file upload (store first, then delete old if store succeeded)
            if ($request->hasFile('id_attachment')) {
                $newPath = $request->file('id_attachment')->store('attachments', 'public');

                // now safely delete old file on SAME disk
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            // Save user details
            $user->fname         = $validated['fname'];
            $user->lname         = $validated['lname'];
            $user->email         = strtolower($validated['email']);
            $user->phone         = $validated['phone'];
            $user->address       = $validated['address'];
            $user->region        = $validated['region'];
            $user->district      = $validated['district'];
            $user->ward          = $validated['ward'];
            $user->nida_number   = $validated['nin'];
            $user->id_attachment = $newPath ?? $oldPath;
            $user->save();

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Successfully updated!',
            ], 200);

        } catch (Exception $e) {
            DB::rollBack();

            // cleanup the newly stored file if it exists but DB failed
            if ($newPath && Storage::disk('public')->exists($newPath)) {
                Storage::disk('public')->delete($newPath);
            }

            return response()->json([
                'status'  => 'error',
                'message' => "Operation Failed: {$e->getMessage()}",
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::find($id);
            if (!$user){ throw new RuntimeException('User not found'); }

            //restrict deleting user having bookings
            $bookings = Booking::where(['user_id'=>$id])->whereIn('status', ['pending','approved'])->first();
            if ($bookings){ throw new RuntimeException('Deleting customer already have booking(s) is restricted'); }

            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully deleted!',
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message'=> "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function addNextOfKin(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'user'          => ['required','integer','exists:users,id'],
            'nok_name'         => ['required','string','min:2'],
            'nok_email'         => ['nullable','email'],
            'nok_phone'         => ['required','string','regex:/^\d{10}$/'],
            'nok_address'       => ['required','string'],
            'nok_relation'        => ['required','string'],
        ], [
            'nok_name.required'      => 'Name is required',
            'nok_name.min'           => 'Name should have at least 2 characters',
            'nok_phone.required'      => 'Phone number is required',
            'nok_phone.regex'         => 'Phone number should have exactly 10 digits',
            'nok_relation.required'   => 'Relation is required',
            'nok_address.required'   => 'Address is required',
        ]);

        try {
            $nok = new NextOfKin();
            $nok->name         = $validated['nok_name'];
            $nok->email         = strtolower($validated['nok_email']);
            $nok->phone         = $validated['nok_phone'];
            $nok->address       = $validated['nok_address'];
            $nok->relation        = $validated['nok_relation'];
            $nok->user_id        = $validated['user'];
            $nok->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Successfully created!',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => "Operation Failed: {$e->getMessage()}",
            ], 500);
        }
    }

    public function updateNextOfKin(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'nok'          => ['required','integer','exists:next_of_kin,id'],
            'nok_name'         => ['required','string','min:2'],
            'nok_email'         => ['nullable','email'],
            'nok_phone'         => ['required','string','regex:/^\d{10}$/'],
            'nok_address'       => ['required','string'],
            'nok_relation'        => ['required','string'],
        ], [
            'nok_name.required'      => 'Name is required',
            'nok_name.min'           => 'Name should have at least 2 characters',
            'nok_phone.required'      => 'Phone number is required',
            'nok_phone.regex'         => 'Phone number should have exactly 10 digits',
            'nok_relation.required'   => 'Relation is required',
            'nok_address.required'   => 'Address is required',
        ]);

        try {
            $nok = NextOfKin::find($validated['nok']);
            if (!$nok) {
                throw new RuntimeException('User not found');
            }

            // Save user details
            $nok->name         = $validated['nok_name'];
            $nok->email         = strtolower($validated['nok_email']);
            $nok->phone         = $validated['nok_phone'];
            $nok->address       = $validated['nok_address'];
            $nok->relation        = $validated['nok_relation'];
            $nok->save();

            return response()->json([
                'status'  => 'success',
                'message' => 'Successfully updated!',
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => "Operation Failed: {$e->getMessage()}",
            ], 500);
        }
    }

    public function destroyNextOfKin($id)
    {
        try {
            $nok = NextOfKin::find($id);
            if (!$nok){ throw new RuntimeException('User not found'); }

            $nok->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully deleted!',
            ], 200);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message'=> "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function exportProfile($customerId): \Symfony\Component\HttpFoundation\Response
    {
        $id = base64_decode($customerId);
        $customer = User::with([
            'booking','booking.schedules','booking.bookingPayments',
            'booking.bookingPlot','booking.appFeePayments'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('system.pages.profiles.profile_export', compact('customer'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,        // allows http(s) if you really need it
                'chroot'               => public_path()// lock to /public so local paths resolve
            ]);

        return $pdf->download(
            sprintf('%s_%s_Profile_%s.pdf', $customer->fname, $customer->lname, Str::random(6))
        );
    }
}
