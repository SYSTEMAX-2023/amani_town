<?php
namespace App\Mail;
namespace App\Http\Controllers;

use App\Models\ApplicationFee;
use App\Models\NextOfKin;
use App\Models\Region;
use App\Models\Terms;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\PlotCategory;
use App\Models\PlotArea;
use App\Models\Plot;
use App\Models\News;
use App\Models\Booking;
use App\Models\Payment;
use Auth;
use Exception;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

use App\Mail\CustomMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Str;

// use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// use Illuminate\Support\Facades\Response;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;
use Storage;

// require __DIR__ . '/vendor/autoload.php';






class WebsiteController extends Controller
{

    public function index()
{
    $company = Company::first();
    $category = PlotCategory::where('status', 'active')->get();
    $areas = PlotArea::where('status', 'active')->get();
    $applicationFee = ApplicationFee::first();
    $landUses = Plot::select('land_use','use_code')->distinct()->get();
    $offers = Terms::where('type', 'offer')->first();
    $terms = Terms::where('type', 'term')->first();
    return view('website.index', compact('company','areas','category','landUses','applicationFee','offers','terms'));
}

    public function about_us(){
    $company = Cache::remember('company_info', 3600, function () {
        return Company::first();
    });

    return view('website.about', compact('company'));
    }


    public function services()
{
    $company = Company::first(); // Only needed once

    $category = PlotCategory::where('status', 'active')->get();
    $area = PlotArea::where('status', 'active')->get();

    $excludedStatuses = ['paid_partial', 'payment_complete', 'approved'];

    // Subquery: Get booked plot IDs
    $bookedPlotIds = DB::table('bookings')
        ->whereIn('status', $excludedStatuses)
        ->pluck('plot_id');

    // Get available plots
    $plots = DB::table('plots')
        ->where('plots.status', 'active')
        ->whereNotIn('plots.id', $bookedPlotIds)
        ->join('plot_categories', 'plots.plot_category', '=', 'plot_categories.id')
        ->join('plot_areas', 'plots.plot_area', '=', 'plot_areas.id')
        ->select(
            'plots.*',
            'plot_categories.name as category_name',
            'plot_categories.id as category_id',
            'plot_areas.address as address',
            'plot_areas.name as area'
        )
        ->orderBy('plots.id', 'DESC')
        ->get();

    return view('website.our_plots', compact('company', 'category', 'area', 'plots'));
}

    public function bookPlots()
    {
        $company = Company::first();
        $areas = PlotArea::where('status', 'active')->get();
        $applicationFee = ApplicationFee::first();
        $landUses = Plot::select('land_use','use_code')->distinct()->get();
        $offers = Terms::where('type', 'offer')->first();
        $terms = Terms::where('type', 'term')->first();
        return view('website.book_plots', compact('areas','applicationFee','company','landUses','offers','terms'));
    }

    public function howTo()
    {
        $company = Company::first();
        return view('website.how_to', compact('company'));
    }

    public function search_plot(Request $request)
{
    $area_data = $request->query('area', 'All');
    $category_data = $request->query('category', 'All');
    $label_data = $request->query('label', 'All');

    $company = Company::first();
    $category = PlotCategory::where('status', 'active')->get();
    $area = PlotArea::where('status', 'active')->get();

    $excludedStatuses = ['paid_partial', 'payment_complete', 'approved'];

    // Subquery: Get booked plot IDs
    $bookedPlotIds = DB::table('bookings')
        ->whereIn('status', $excludedStatuses)
        ->pluck('plot_id');

    // Base query for plots not booked with excluded statuses
    $baseQuery = DB::table('plots')
        ->where('plots.status', 'active')
        ->whereNotIn('plots.id', $bookedPlotIds)
        ->join('plot_categories', 'plots.plot_category', '=', 'plot_categories.id')
        ->join('plot_areas', 'plots.plot_area', '=', 'plot_areas.id')
        ->select(
            'plots.*',
            'plot_categories.name as category_name',
            'plot_categories.id as category_id',
            'plot_areas.address as address',
            'plot_areas.name as area'
        );

    // Full list for filters
    $plots_filter = $baseQuery->orderBy('plots.id', 'DESC')->get();

    // Clone base query for filtered plots
    $filteredPlotsQuery = clone $baseQuery;

    if ($area_data !== 'All') {
        $filteredPlotsQuery->where('plots.plot_area', $area_data);
    }

    if ($category_data !== 'All') {
        $filteredPlotsQuery->where('plots.plot_category', $category_data);
    }

    if ($label_data !== 'All') {
        $filteredPlotsQuery->where('plots.id', $label_data);
    }

    $plots = $filteredPlotsQuery->orderBy('plots.id', 'DESC')->get();

    return view('website.search_plot', compact(
        'company', 'category', 'area',
        'plots_filter', 'plots',
        'area_data', 'category_data', 'label_data'
    ));
}

    public function news()
{
    $company = Cache::remember('company_info', 3600, function () {
        return Company::first();
    });

    $news = News::where('status', 'published')
                ->orderBy('created_at', 'desc')
                ->get();

    return view('website.news', compact('company', 'news'));
}

public function news_details($id)
{
    $company = Cache::remember('company_info', 3600, function () {
        return Company::first();
    });

    $news = News::findOrFail($id);

    return view('website.news_details', compact('company', 'news'));
}

public function contact_us()
{
    $company = Cache::remember('company_info', 3600, function () {
        return Company::first();
    });

    return view('website.contact', compact('company'));
}

    public function contact_us_request(Request $request){

        try {


            $toEmail = $request->company_email;
            $subject = 'Contact Us Request';
            // $body = 'Hello! There is a new Booking for Plot  '.$request->firstname.' .  Please visit the system for more details';
            $body =
            "Hello!

            This is a message from the Contact Us form.

            Details:
            First Name: " . $request->firstname . "
            Last Name: " . $request->lastname . "
            Phone: " . $request->phone . "
            Email: " . $request->email . "
            Message:
            " . $request->message;



            Mail::raw($body, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function login(){
    if (Auth::check()) {
        return redirect('dashboard');
    }

    $company = Cache::remember('company_info', 3600, function () {
        return Company::first();
    });

    return view('system.login', compact('company'));
}

    public function register(){
        $regions = Region::all();
        return view('system.register', compact('regions'));
    }

    public function user_login(Request $request){
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

     try {
         $user = User::where('email', $request->email)->first();

         if (!$user || !Hash::check($request->password, $user->password)) {
             return response()->json([
                 'status' => 'error',
                 'message' => 'Invalid credentials.',
             ], 401);
         }

         if($user->verified === 'no'){
             session(['email' => $user->email]);
             $code = strtoupper(Str::random(6));
             $user->code = $code;
             $user->save();

             $toEmail = $request->email;
             $subject = 'Email Verification';
             $body = 'Hello! Your Email Verification Code is  '.$code;

             Mail::raw($body, function ($message) use ($toEmail, $subject) {
                 $message->to($toEmail)
                     ->subject($subject);
             });

             return response()->json([
                 'status' => 'error',
                 'message' => 'Sorry, Your Email is not Verified, The Verification Code is sent  to your Email.',
                 'redirect' => 'verify_email'
             ], 401);
         }

        // Log the user in
        Auth::login($user);
         logActivity('Logged In', 'login');

//        session([
//            'id' => $user->id,
//            'fname' => $user->fname,
//            'lname' => $user->lname,
//            'email' => $user->email,
//            'user_type' => $user->user_type,
//        ]);

        if ($user->user_type === 'staff'){
            $next = session()->pull('url.intended', route('dashboard'));
        }
        else{
            $next = session('plot') ? url('/plot/'.session('plot').'/booking/check-out') : session()->pull('url.intended', route('user_dashboard'));
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Logged in successfully!',
            'next' => $next,
        ], 200);

        } catch (Exception $e) {
           //return redirect()->back()->with('error', 'Operation Failed!');
         return response()->json([
             'status' => 'success',
             'message' => "Operation failed: {$e->getMessage()}"
         ], 500);
        }
    }

    public function user_registration(Request $request){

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
            'id_attachment' => ['nullable','file','mimes:png,jpg,jpeg,pdf','max:5120'], //size cap 5MB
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

            //User details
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
            $user->password = Hash::make('123456');
            $user->user_type = 'customer';
            $user->status = 'active';
            $user->code = $code;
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

            DB::commit();

            $to = $request->email;
            $subject = 'Email Verification';
            $body = "Hello! Your Email Verification Code is {$code}";
            $sendEmail = sendEmail($to, $subject, $body);
            session(['email' => $user->email]);

            return response()->json([
                'status' => 'success',
                'message' => 'Registration Successfully! Please Check Email for Verification Link',
                'user' => $user,
            ], 200);
            // return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
            DB::rollBack();

            //safely delete the stored id_attachment if the DB failed
            if ($IdPath && Storage::disk('public')->exists($IdPath)){
                Storage::disk('public')->delete($IdPath);
            }

           return response()->json([
               'status', 'error',
               'message', "Operation Failed: {$e->getMessage()}",
           ], 500);
        }
    }

    public function forgot_password(){
        $company = Company::first();
        return view('system.forgot_password',compact('company'));
    }

    public function get_new_password(Request $request){
        $code = strtoupper(Str::random(6));
        try {

            $user = User::where('email',$request->email)->first();
            $user->password = Hash::make($code);
            $user->save();

            $toEmail = $request->email;
            $subject = 'New Password';
            $body = 'Hello! Your New Password is '.$code;

            Mail::raw($body, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });


            return response()->json([
                'message' => 'Operation successful.',
                'user' => $user,
            ]);


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }
    }

    public function verify_email(){
        $company = Company::first();
        return view('system.verify_email',compact('company'));
    }

    public function email_verification(Request $request){

        $code = strtoupper(Str::random(6));
        session(['code'=>$code]);
        try {
            $email = session('email');
            $user = User::where(['email'=>$email,'code'=>$request->code])->first();
            if (!$user){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid Code',
                ], 400);
            }

            $user->password = Hash::make($code);
            $user->verified = 'yes';
            $user->save();

            $toEmail = $email;
            $subject = 'Login Credentials';
            $body = "Hello {$user->fname}! \n Login using your email ({$user->email})  and {$code} as your password";

            Mail::raw($body, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });

             //Auth::login($user);
//                session([
//                    'id' => $user->id,
//                    'fname' => $user->fname,
//                    'lname' => $user->lname,
//                    'email' => $user->email,
//                    'user_type' => $user->user_type,
//                ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Email Verified Successfully, login details sent to your email',
                'user' => $user,
            ], 200);


        } catch (Exception $e) {
           //return redirect()->back()->with('error', 'Operation Failed!');
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }


    public function plot_details($id){
        $plotId = base64_decode($id);
        $plot = Plot::with(['plotArea','plotCategory'])->find($plotId);
        $company = Company::first();
        $user = Auth::user();
        return view('website.plot_details', compact('company','plot','user'));
    }



    //// USER FUNCTIONS

    public function user_dashboard(){
        if (!Auth::check()) { return redirect('/'); }

        $company = Company::first();
        $user = Auth::user();
        $bookings = Booking::with(['appFeePayments'])->where(['user_id' => optional($user)->id])->latest()->get();
        return view('system.user_dashboard',compact('company','user','bookings'));
    }

    public function user_favourite_plots(){
        if (!Auth::check()) { return redirect('/'); }
        $company = Company::first();
        $user = auth()->user();
        return view('system.user_favourite_plots',compact('company','user'));
    }

    public function user_purchased_plots(){
        if (!Auth::check()) { return redirect('/'); }
        $company = Company::first();
        $user = Auth::user();
        $bookings = Booking::with(['appFeePayments','bookingPlot','schedules'])->where(['user_id' => optional($user)->id])->latest()->get();

        return view('system.user_purchased_plots',compact('company','user','bookings'));
    }

    public function user_payment(){
        if (!Auth::check()){ return redirect('/'); }

        $company = Company::first();
        $user = Auth::user();
        $bookings = Booking::with(['appFeePayments','bookingPlot','bookingPayments','schedules'])
            ->where(['user_id' => optional($user)->id,'status'=>'approved'])
            ->latest()
            ->get();

        return view('system.user_payment', compact('company', 'user', 'bookings'));
}

    public function user_profile(){
        if (!Auth::check()) { return redirect('/'); }
        $company = Company::first();
        $user = auth()->user();
        return view('system.user_profile',compact('company','user'));
    }

    public function user_change_password(){
        if (!Auth::check()) { return redirect('/'); }
        $company = Company::first();
        $user = auth()->user();
        return view('system.user_change_password',compact('company','user'));
    }

    ///ADMIN  FUNCTIONS
    public function dashboard(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $userCount = User::whereIn('status', ['active'])->where('user_type','customer')->count();
        return view('system.pages.staff_dashboard',compact('company','userCount'));
    }

    public function general_setting(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        return view('system.pages.general_setting',compact('company'));
    }

    public function update_company(Request $request){
        $request->validate([
            'id' => ['required', 'integer','exists:companies,id'],
            'company_name' => ['required', 'string','min:3'],
            'phone_one' => ['required', 'numeric','min:10'],
            'phone_two' => ['nullable', 'numeric','min:10'],
            'email' => ['required', 'string','email'],
            'address' => ['required', 'string'],
            'ward' => ['required', 'string'],
            'district' => ['required', 'string'],
            'region' => ['required', 'string'],
            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg'],
        ]);

        $newPath = null;
     try {
         $company = Company::find($request->id);
         if (!$company){ throw new RuntimeException('Company not found'); }

         $oldPath = $company->logo;
         if ($request->hasFile('logo')) {
             $newPath = $request->file('logo')->store('logos', 'public');

             //safely delete old file on SAME disk
             if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                 Storage::disk('public')->delete($oldPath);
             }
         }

         $company->company_name = $request->company_name;
         $company->phone_one = $request->phone_one;
         $company->phone_two = $request->phone_two ?? null;
         $company->email = $request->email;
         $company->address = $request->address;
         $company->ward = $request->ward;
         $company->district = $request->district;
         $company->region = $request->region;
         $company->logo = $newPath ?? $oldPath;
         $company->save();

         return response()->json([
             'status' => 'success',
             'message' => 'Successfully updated!',
         ], 200);

     } catch (Exception $e) {
         //delete the newly stored file if the DB failed
         if (Storage::disk('public')->exists($newPath)) {
             Storage::disk('public')->delete($newPath);
         }

        return response()->json([
            'status' => 'error',
            'message' => "Operation failed: {$e->getMessage()}"
        ], 500);
     }
    }

    public function profile(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $company = Company::first();
        // $plot = Plot::findOrFail($request->id);
        $user = auth()->user();
        return view('system.pages.user_profile',compact('company','user'));
    }

    public function change_password(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        return view('system.pages.change_password',compact('company'));
    }


    ////PLOT CATEGORY

    public function plot_category(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $categories = PlotCategory::all();
        return view('system.pages.plot_category',compact('company','categories'));
    }

    public function add_category(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $request->validate([
            'name' => [
                'required', 'string','max:255',
                Rule::unique('plot_categories', 'name'),
            ],
        ]);

        try {
            $category = new PlotCategory();
            $category->name = $request->name;
            $category->cat_code = $this->generateCategoryCode();
            $category->created_by = auth()->id();
            $category->updated_by = auth()->id();
            $category->save();

            return redirect()->back()->with('success', 'Operation Successfully!');
        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }
    }

    private function generateCategoryCode()
    {
        $code = 1000;

        $category = PlotCategory::latest()->first();
        if($category && $category->cat_code){
            return $category->cat_code + 1;
        }

        return $code;
    }

    public function update_category(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'name' => [
                'required', 'string','max:255',
                Rule::unique('plot_categories', 'name')
                    ->ignore($request->id),
            ],
            'status' => 'required|in:active,suspended',
        ]);

        try {
            $category = PlotCategory::findOrFail($request->id);
            $category->name = $request->name;
            $category->status = $request->status;
            $category->save();

            return redirect()->back()->with('success', 'Operation Successfully!');
        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }
    }

    public function delete_category(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            $category = PlotCategory::findOrFail($request->id);
            $category->status = 'deleted';
            $category->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }



       ////PLOT AREA

    public function plot_area(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $area = PlotArea::with('plot')->latest()->get();
        return view('system.pages.plot_area',compact('company','area'));
    }

    public function add_area(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'name' => ['required', 'string','max:255'],
            'address' => ['required', 'string'],
            'size' => ['required', 'numeric'],
            'ward' => ['required', 'string'],
            'district' => ['required', 'string'],
            'region' => ['required', 'string'],
        ]);

        try {
            $area = new PlotArea();
            $area->name = $request->name;
            $area->address = $request->address;
            $area->size = $request->size;
            //$area->longitude = $request->longitude ?? null;
            //$area->latitude = $request->latitude ?? null;
            $area->ward = $request->ward;
            $area->district = $request->district;
            $area->region = $request->region;
            $area->created_by = Auth::id();
            $area->updated_by = Auth::id();
            $area->status = 'active';
            $area->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully created!',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => " Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function update_area(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'name' => ['required', 'string','max:255'],
            'address' => ['required', 'string'],
            'size' => ['required', 'numeric'],
            'ward' => ['required', 'string'],
            'district' => ['required', 'string'],
            'region' => ['required', 'string'],
        ]);


        try {
            $area = PlotArea::find($request->id);
            $area->name = $request->name;
            $area->address = $request->address;
            $area->size = $request->size;
            //$area->longitude = $request->longitude;
            //$area->latitude = $request->latitude;
            $area->ward = $request->ward;
            $area->district = $request->district;
            $area->region = $request->region;
            $area->updated_by = Auth::id();
            $area->status = $request->status;
            $area->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully updated!',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => " Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    public function delete_area(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            //prevent deleting area having plots
            $plot = Plot::where(['area_id'=>$request->id])->first();
            if($plot){ throw new RuntimeException('Sorry this area already have plots'); }

            //now delete
            $area = PlotArea::find($request->id)->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully deleted!',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => " Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }


    ///NEWS

    public function news_list(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $news = News::whereIn('status', ['published', 'unpublished'])->get();
        return view('system.pages.news_list',compact('company','news'));
    }

    public function add_news(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $area = PlotArea::whereIn('status', ['active', 'suspended'])->get();
        return view('system.pages.add_news',compact('company','area'));
    }

    public function create_news(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'title' => [
                'required', 'string','max:255',
                Rule::unique('news', 'title')
                    ->ignore($request->id)
                    ->where(function ($query) {
                        return $query->where('status', '!=', 'deleted');
                    }),
            ],

        ]);

        $imagePath = null;
         if ($request->hasFile('image')) {
             $imagePath = $request->file('image')->store('logos', 'public');
         }


        try {
            $news = new News();
            $news->title = $request->title;
            $news->description = $request->editor;
            $news->status = 'unpublished';
            $news->featured_image = $imagePath;
            $news->created_by = session('id');
            $news->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function update_news(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'title' => [
                'required', 'string','max:255',
                Rule::unique('news', 'title')
                    ->ignore($request->id)
                    ->where(function ($query) {
                        return $query->where('status', '!=', 'deleted');
                    }),
            ],
        ]);

        $imagePath = null;



        try {
            $news = News::findOrFail($request->id);

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('logos', 'public');
            }
            else{
               $imagePath = $news->featured_image;
            }


            $news->title = $request->title;
            $news->description = $request->editor;
            $news->status = $request->status;
            $news->featured_image = $imagePath;
            $news->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function delete_news(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            $news = News::findOrFail($request->id);
            $news->status = 'deleted';
            $news->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    ///PLOTS
    public function add_plot(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $category = PlotCategory::whereIn('status', ['active'])->get();
        $area = PlotArea::whereIn('status', ['active'])->get();
        return view('system.pages.add_plot',compact('company','category','area'));
    }

    public function create_plot(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
                 'plot_id' => [
                'required', 'string','max:255',
                Rule::unique('plots', 'plot_id')
                    ->where(function ($query) {
                        return $query->where('status', '!=', 'deleted');
                    }),
            ],

        ]);

        $imagePath = 'logos/ihupg1GIXcmIUXtY3lptoQmt86VNRRl3zX4nvNeG.avif';
         if ($request->hasFile('image')) {
             $imagePath = $request->file('image')->store('logos', 'public');
         }
        $docPath = null;
         if ($request->hasFile('document')) {
             $docPath = $request->file('document')->store('logos', 'public');
         }


        try {
            $plot = new Plot();
            $plot->plot_id = $request->plot_id;
            $plot->plot_label = $request->plot_label;
            $plot->size = $request->size;
            $plot->length = $request->length;
            $plot->width = $request->width;
            $plot->price = $request->price;
            $plot->plot_area = $request->plot_area;
            $plot->plot_category = $request->plot_category;
            $plot->plot_image = $imagePath;
            $plot->plot_document = $docPath;
            $plot->created_by = session('id');
            $plot->status = 'active'; // or set based on your logic
            $plot->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function update_plot(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'plot_id' => [
                'required', 'string','max:255',
                Rule::unique('plots', 'plot_id')
                    ->ignore($request->id)
                    ->where(function ($query) {
                        return $query->where('status', '!=', 'deleted');
                    }),
            ],
        ]);

        $imagePath = null;
        $docPath = null;



        try {
            $plot = Plot::findOrFail($request->id);

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('logos', 'public');
            }
            else{
               $imagePath = $plot->plot_image;
            }
              if ($request->hasFile('document')) {
                $docPath = $request->file('document')->store('logos', 'public');
            }
            else{
               $docPath = $plot->plot_document;
            }


            $plot->plot_id = $request->plot_id;
            $plot->plot_label = $request->plot_label;
            $plot->size = $request->size;
            $plot->length = $request->length;
            $plot->width = $request->width;
            $plot->price = $request->price;
            $plot->plot_area = $request->plot_area;
            $plot->plot_category = $request->plot_category;
            $plot->plot_image = $imagePath;
            $plot->plot_document = $docPath;
            $plot->status = $request->status;
            $plot->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function delete_plot(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            $plot = Plot::findOrFail($request->id);
            $plot->status = 'deleted';
            $plot->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function save_coordinates(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            $plot = Plot::findOrFail($request->id);
            $plot->plot_longitude = $request->longitude;
            $plot->plot_latitude = $request->latitude;
            $plot->save();

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function plot_list(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $company = Company::first();
        $plots = Plot::with(['plotArea'])->get();
        $appFee = ApplicationFee::first();

        return view('system.pages.plot_list',compact('company','plots','appFee'));
    }

    public function download_excel_format(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

     $spreadsheet = new Spreadsheet();
     $sheet = $spreadsheet->getActiveSheet();

    // Define headers
        $headers = [
            'A' => 'Plot ID',
            'B' => 'Plot Label',
            'C' => 'Plot Size in sqm',
            'D' => 'Length in meters',
            'E' => 'Width in meters',
            'F' => 'Plot Price in TZS',
            'G' => 'Plot Area',
            'H' => 'Plot Category',
        ];

        // Set headers and auto-size columns
        foreach ($headers as $column => $title) {
            $sheet->setCellValue($column . '1', $title);
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

       $areas = PlotArea::where('status', 'active')->pluck('name')->toArray();
       $categories = PlotCategory::where('status', 'active')->pluck('name')->toArray();


        // Create a hidden sheet for dropdown values
        $hiddenSheet = $spreadsheet->createSheet();
        $hiddenSheet->setTitle('dropdowns');

        // Fill hidden sheet with options
        $row = 1;
        foreach ($areas as $area) {
            $hiddenSheet->setCellValue('A' . $row, $area);
            $row++;
        }

        $row = 1;
        foreach ($categories as $cat) {
            $hiddenSheet->setCellValue('B' . $row, $cat);
            $row++;
        }

        // Add dropdowns to main sheet (rows 2 to 100 for example)
        for ($i = 2; $i <= 100; $i++) {
            // Plot Area dropdown
            $areaValidation = $sheet->getCell('G' . $i)->getDataValidation();
            $areaValidation->setType(DataValidation::TYPE_LIST);
            $areaValidation->setErrorStyle(DataValidation::STYLE_STOP);
            $areaValidation->setAllowBlank(true);
            $areaValidation->setShowInputMessage(true);
            $areaValidation->setShowErrorMessage(true);
            $areaValidation->setShowDropDown(true);
            $areaValidation->setErrorTitle('Invalid input');
            $areaValidation->setError('Value is not in list.');
            $areaValidation->setFormula1('dropdowns!$A$1:$A$' . count($areas));

            // Plot Category dropdown
            $catValidation = $sheet->getCell('H' . $i)->getDataValidation();
            $catValidation->setType(DataValidation::TYPE_LIST);
            $catValidation->setErrorStyle(DataValidation::STYLE_STOP);
            $catValidation->setAllowBlank(true);
            $catValidation->setShowInputMessage(true);
            $catValidation->setShowErrorMessage(true);
            $catValidation->setShowDropDown(true);
            $catValidation->setErrorTitle('Invalid input');
            $catValidation->setError('Value is not in list.');
            $catValidation->setFormula1('dropdowns!$B$1:$B$' . count($categories));
        }

        // Hide the dropdowns sheet
        $spreadsheet->setActiveSheetIndex(0);
        $spreadsheet->getSheetByName('dropdowns')->setSheetState(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::SHEETSTATE_HIDDEN);

        // Export the file
        $writer = new Xlsx($spreadsheet);
        $filename = 'plot_template.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $filename);
        $writer->save($temp_file);

        return response()->download($temp_file, $filename)->deleteFileAfterSend(true);
}

    public function upload_plot22(Request $request) {
        if (!Auth::check()) { return redirect('/'); }

    $request->validate([
        'file' => 'required|mimes:xlsx,xls',
    ]);

    try {
        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Skip the header row (index 0)
        // for ($i = 1; $i < count($rows); $i++) {
        //     $row = $rows[$i];
        //     $plotId = $row[0];
        //     $label = $row[1];

        //     // Check if Plot ID or Label already exists
        //     if (Plot::where('plot_id', $plotId)->exists() || Plot::where('plot_label', $label)->exists()) {
        //         continue; // Skip this row
        //     }

        //     // Match PlotArea and PlotCategory by name
        //     $area = PlotArea::where('name', $row[6])->where('status', 'active')->first();
        //     $category = PlotCategory::where('name', $row[7])->where('status', 'active')->first();

        //     if (!$area || !$category) {
        //         continue; // Skip if area or category is not valid
        //     }

        //     Plot::create([
        //         'plot_id' => $plotId, // Optional — only if you're manually assigning IDs
        //         'plot_label' => $label,
        //         'size' => $row[2],
        //         'length' => $row[3],
        //         'width' => $row[4],
        //         'price' => $row[5],
        //         'plot_area' => $area->id,
        //         'plot_category' => $category->id,
        //         'status' => 'active',
        //     ]);
        // }

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $plotId = $row[0];
            $label = $row[1];

            if (Plot::where('plot_id', $plotId)->exists() || Plot::where('plot_label', $label)->exists()) {
                Log::info("Skipped existing plot_id: $plotId or plot_label: $label");
                continue;
            }

            $area = PlotArea::where('name', $row[6])->where('status', 'active')->first();
            $category = PlotCategory::where('name', $row[7])->where('status', 'active')->first();

            if (!$area || !$category) {
                Log::warning("Invalid area or category at row $i: area={$row[6]}, category={$row[7]}");
                continue;
            }

            Plot::create([
                'plot_id' => $plotId,
                'plot_label' => $label,
                'size' => $row[2],
                'length' => $row[3],
                'width' => $row[4],
                'price' => $row[5],
                'plot_area' => $area->id,
                'plot_category' => $category->id,
                'status' => 'active',
            ]);

            Log::info("Inserted plot with id: $plotId, label: $label");
        }

        return redirect()->back()->with('success', 'Plots uploaded successfully!');

    } catch (Exception $e) {
        return redirect()->back()->with('error', 'Failed to upload plots: ' . $e->getMessage());
    }
}

    public function upload_plot(Request $request) {
    if (!Auth::check()) { return redirect('/'); }
    if (!isStaff()){ return redirect('user_dashboard'); }

    $request->validate([
        'file' => 'required|mimes:xlsx,xls',
    ]);

    try {
        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $plotId = $row[0];
            $label = $row[1];

            if (Plot::where('plot_id', $plotId)->exists() || Plot::where('plot_label', $label)->exists()) {
                continue;
            }

            $area = PlotArea::where('name', $row[6])->where('status', 'active')->first();
            $category = PlotCategory::where('name', $row[7])->where('status', 'active')->first();

            if (!$area || !$category) {
                continue;
            }

           Plot::create([
                'plot_id' => $plotId,
                'plot_label' => $label,
                'size' => $row[2],
                'length' => $row[3],
                'width' => $row[4],
                'price' => $row[5] ?? '0',
                'plot_area' => $area->id,
                'plot_category' => $category->id,
                'status' => 'active',
                'created_by' => session('id'),
                 'plot_image' => 'logos/ihupg1GIXcmIUXtY3lptoQmt86VNRRl3zX4nvNeG.avif',
            ]);

        }

        return response()->json(['message' => 'Plots uploaded successfully!'], 200);

    } catch (Exception $e) {
        return response()->json(['message' => 'Failed to upload plots: ' . $e->getMessage()], 500);
    }
}

    ////BOOKINGS
    public function pending_booking(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $company = Company::first();
        $booking = Booking::whereIn('bookings.status', ['pending'])
        ->join('plots', 'plots.id', '=', 'bookings.plot_id')
        ->select('bookings.*', 'plots.*','bookings.id as booking_id')
        ->get();
        return view('system.pages.pending_booking',compact('company','booking'));
    }

    public function approved_booking(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $company = Company::first();
        $booking = Booking::whereIn('bookings.status', ['payment_complete','paid_partial','approved'])
        ->join('plots', 'plots.id', '=', 'bookings.plot_id')
         ->select('bookings.*', 'plots.*','bookings.id as booking_id','bookings.status as booking_status')
        ->get();

          $payment = Payment::whereIn('payments.status', ['approved'])
        ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
        ->select(DB::raw('SUM(payments.payment_amount) as payment_amount, bookings.id as booking_id'))
        ->groupBy('bookings.id') // This is the key fix
        ->get();
         $customer = User::where('status','active')->where('user_type','customer')->get();
        $paymentList = Payment::whereIn('payments.status', ['pending', 'approved', 'rejected'])
        ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
         ->join('plots', 'plots.id', '=', 'bookings.plot_id')
        ->select('bookings.*', 'payments.*', 'plots.*','payments.status as payment_status','payments.created_at as payment_date')
        ->get();
        $excludedStatuses = ['paid_partial', 'payment_complete', 'approved'];
        $plots = Plot::whereIn('plots.status', ['active'])
        ->leftJoin('bookings', function($join) use ($excludedStatuses) {
            $join->on('plots.id', '=', 'bookings.plot_id')
                 ->whereIn('bookings.status', $excludedStatuses);
        })
        ->whereNull('bookings.id') // No booking OR booking with status NOT in excluded list
        ->join('plot_categories', 'plots.plot_category', '=', 'plot_categories.id')
        ->join('plot_areas', 'plots.plot_area', '=', 'plot_areas.id')
        ->select(
            'plots.*',
            'plot_categories.name as category_name',
            'plot_categories.id as category_id',
            'plot_areas.address as address',
            'plot_areas.name as area'
        )->orderBy('plots.id', 'DESC')
        ->get();
        return view('system.pages.approved_booking',compact('company','booking','payment','paymentList','plots','customer'));
    }

    public function plot_payment(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        $company = Company::first();
        $category = PlotCategory::whereIn('status', ['active', 'suspended'])->get();
        $paymentList = Payment::whereIn('payments.status', ['pending'])
        ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
        ->join('plots', 'plots.id', '=', 'bookings.plot_id')
        ->select('bookings.*', 'payments.*', 'plots.*','payments.status as payment_status','payments.id as payment_id','bookings.id as booking_id')
        ->get();
         $payment = Payment::whereIn('payments.status', ['approved'])
        ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
        ->select(DB::raw('SUM(payments.payment_amount) as payment_amount, bookings.id as booking_id'))
        ->groupBy('bookings.id') // This is the key fix
        ->get();
        return view('system.pages.plot_payment',compact('company','category','paymentList','payment'));
    }

    public function create_booking(Request $request){
//        if (!Auth::check()) { return redirect('/'); }

              $request->validate([
            'plot_id' => [
                'required', 'string', 'max:255',
                Rule::unique('bookings', 'plot_id')
                    ->ignore($request->id)
                    ->where(function ($query) use ($request) {
                        return $query->where('user_id', $request->user_id);
                    }),
            ],
            'user_id' => 'required',
        ], [
            'plot_id.unique' => 'Sorry!! You have already booked this plot.',
            'user_id.required' => 'Sorry!! To book a Plot you first have to  Login. .', // optional custom message
        ]);


        try {
            $booking = new Booking();
            $booking->message = $request->message;
            $booking->fullname = $request->fullname;
            $booking->email = $request->email;
            $booking->phone = $request->phone;
            $booking->plot_id = $request->plot_id;
            $booking->visit_date = $request->visit_date;
            $booking->user_id = $request->user_id;
            $booking->save();

            $toEmail = $request->company_email;
            $subject = 'New Plot Visit Booking';
            $body = 'Hello! There is a new visit Booking for Plot  '.$request->plot_name.' . on Date  '.$request->visit_date.' Please visit the system for more details';

            Mail::raw($body, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function manage_booking(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            $booking = Booking::findOrFail($request->id);
            $booking->status = $request->status;
            $booking->rejection_reason = $request->reason;
            $booking->selling_price = $request->selling_price;
            $booking->installment_no = $request->installment;
            $booking->due_date = $request->duedata;
            $booking->save();

            if($request->status === 'approved' || $request->status === 'rejected'){
            $toEmail = $request->customer_email;
            $subject = 'Plot Booking Feedback';
            $body = 'Hello! Your Plot Booking has been '.$request->status.' .  Please visit the website for more details';

            Mail::raw($body, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });
            }

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function add_payment(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

            $request->validate([
                'reference' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('payments', 'reference')
                        ->ignore($request->id)
                        ->where(function ($query) {
                            return $query->where('status', '!=', 'deleted');
                        }),
                ],
            ], [
                'reference.unique' => 'Sorry!! Payment Reference Exists.',
                'reference.required' => 'Sorry!! Payment Reference number is required.',
            ]);



        $imagePath = null;
         if ($request->hasFile('image')) {
             $imagePath = $request->file('image')->store('logos', 'public');
         }


        try {
            $payment = new Payment();
            $payment->booking_id = $request->booking_id;
            $payment->payment_amount = $request->amount;
            $payment->attachment = $imagePath;
            $payment->reference = $request->reference;
            $payment->save();

            // $booking = Booking::findOrFail($request->id);
            // $booking->status = $request->status;
            // $booking->save();


            $toEmail = $request->company_email;
            $subject = 'Plot Payment';
            $body = 'Hello! There is a new Plot Payment done , Please visit the system for more details';

            Mail::raw($body, function ($message) use ($toEmail, $subject) {
                $message->to($toEmail)
                        ->subject($subject);
            });

            return redirect()->back()->with('success', 'Operation Successfully!');


        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }


    }

    public function approve_payment(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

            try {
                $payment = Payment::findOrFail($request->id);
                $payment->status = 'approved';
                $payment->save();

                if($request->paid == $request->pending){
                $booking = Booking::findOrFail($request->booking_id);
                $booking->status = 'payment_complete';
                $booking->save();
                }else{
                $booking = Booking::findOrFail($request->booking_id);
                $booking->status = 'paid_partial';
                $booking->save();
                }

                return redirect()->back()->with('success', 'Operation Successfully!');
            } catch (Exception $e) {
               return redirect()->back()->with('error', 'Operation Failed!');
            }
       }

    public function reject_payment(Request $request){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }

        try {
            $payment = Payment::find($request->id);
            $payment->status = 'rejected';
            $payment->save();

            return redirect()->back()->with('success', 'Operation Successfully!');
        } catch (Exception $e) {
           return redirect()->back()->with('error', 'Operation Failed!');
        }
    }

    ///CUSTOMER
    public function customer_list(){
        if (!Auth::check()) { return redirect('/'); }
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $user = User::where('user_type','customer')->latest()->get();
        return view('system.pages.customer_list',compact('company','user'));
    }

    public function sendEmail(){
        $details = [
            'subject' => 'Welcome to GenEnter',
            'title' => 'Hello from GenEnter!',
            'body' => 'This is a test email sent from Laravel using SMTP settings.'
        ];

        Mail::to('jhnsnjr1177@gmail.com')->send(new CustomMail($details));

        return response()->json(['message' => 'Email sent successfully']);
    }


     public function update_profile(Request $request){
         if (!Auth::check()) { return redirect('/'); }
         //if (!isStaff()){ return redirect('user_dashboard'); }

        $request->validate([
            'email' => [
                'required', 'string','max:255',
                Rule::unique('users', 'email')
                    ->ignore(Auth::id())
//                    ->where(function ($query) {
//                        return $query->where('status', '!=', 'deleted');
//                    }),
            ],
        ]);


        try {
            $user = User::find(Auth::id());
            $user->fname = $request->fname;
            $user->lname = $request->lname;
            $user->phone = $request->phone;
            $user->email = $request->email;
            $user->address = $request->address;
            $user->save();

            return redirect()->back()->with('success', 'Operation Successfully!');
        } catch (Exception $e) {
           return redirect()->back()->with('error', "Operation Failed! {$e->getMessage()}");
        }
    }

     public function update_password(Request $request)
     {
         $user = $request->user();
         if(! $user){
             if ($request->expectsJson()) {
                 return response()->json(['status'=>'error', 'message' => 'Unauthorized'], 401);
             }

             return redirect()->back()->with('error', 'Unauthorized');
         }

         $request->validate([
             'password' => ['required', 'string', 'min:6', 'confirmed']
         ]);

        try {
            $user->password =  Hash::make($request->password);
            $user->save();

            if($request->expectsJson()){
                return response()->json(['status' => 'success', 'message' => 'Password updated successfully!']);
            }

            return redirect()->back()->with('success', 'Password updated successfully!');
        } catch (Exception $e) {
            if($request->expectsJson()){
                return response()->json(['status' => 'error', 'message' => 'Operation Failed! '.$e->getMessage()]);
            }

           return redirect()->back()->with('error', 'Operation Failed! '.$e->getMessage());
        }
    }


    public function logout(Request $request){
        if ($request->user()) {
            logActivity('Logged Out', 'logout');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }


}
