<?php

use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\Plot;
use App\Models\SocialLink;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Jenssegers\Agent\Agent;

if (!function_exists('logActivity')) {
    /**
     * Collect user agents and save activity performed
     * @param $name = An activity performed e.g. Created user, Logged in, etc
     * @param string $type = An activity action e.g. delete,create,update and login,logout for Auth attempts
     * @param string $channel = only two options: 'api' or 'web' (api for api requests and web for web requests)
     * @return mixed
     */
    function logActivity($name, string $type = 'update', string $channel = 'web'): mixed
    {
        $agent = new Agent();
        $user = Auth::user();
        $request = request();
        if (!$user) return null;

        try {
            return ActivityLog::create([
                'user_id' => $user->id,
                'activity_name' => $name,
                'activity_type' => $type,
                'ip' => $request->ip(),
                'browser' => $agent->browser(),
                'browser_version' => $agent->version($agent->browser()),
                'platform' => $agent->platform(),
                'platform_version' => $agent->version($agent->platform()),
                'device' => $agent->device(),
                'user_agent' => $request->header('User-Agent'),
                'channel' => $channel,
                'channel_uri' => $request->getRequestUri(),
                //'company_id' => $user->company_id,
            ]);
        }
        catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('timeAgo')) {
    function timeAgo($datetime, $locale = 'en', $fullDateAfterDays = 1): string
    {
        $date = Carbon::parse($datetime)->locale($locale);

        if ($date->diffInDays(now()) > $fullDateAfterDays) {
            // Return full date if older than 1 day
            //return $date->translatedFormat('F j, Y g:i A'); // Example: May 5, 2024 2:15 PM
            return $date->translatedFormat('M d, Y H:i'); // Example: 2024-05-14 2:15 PM
        }

        return $date->diffForHumans();
    }
}

if (!function_exists('hasPermissionTo')) {
    function hasPermissionTo($slug): bool
    {
        $user = request()->user();
        if (!$user || !$user->hasPermission($slug)) return false;

        return true;
    }
}

if(!function_exists('isAdmin')){
    function isAdmin(): bool
    {
        $user = Request::user();
        return $user && $user->is_admin;
    }
}

if(!function_exists('isStaff')){
    function isStaff(): bool
    {
        $user = request()->user();
        return $user && $user->user_type === 'staff';
    }
}

if(!function_exists('pendingBooking')){
    function pendingBooking(){
        return Booking::where(['status'=>'pending'])->get();
    }
}

if(!function_exists('pendingPayment')){
    function pendingPayment(){
        return Payment::where(['status'=>'pending'])->get();
    }
}

if(!function_exists('pendingContract')){
    function pendingContract(){
        return Contract::where(['status'=>'pending'])->get();
    }
}

if(!function_exists('sendEmail')){
    function sendEmail($to, $subject, $body){
        return Mail::raw($body, static function ($message) use ($to, $subject) {
            $message->to($to)
                ->subject($subject);
        });
    }
}

if (!function_exists('userNav')) {
    function userNav($link)
    {
        return '<div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <a href="'.route('user_dashboard').'" class="nav-link" id="v-pills-home-tab"
                       data-toggle="pill" role="tab" aria-controls="v-pills-home" aria-selected="true"'.
                        ($link === 'dashboard' ? ' style="background-color:#ccc"' : '') . '>
                       <i class="bx bx-home-alt"></i> Dashboard
                    </a>
                    <a href="'.route('user_purchased_plots').'" class="nav-link" id="v-pills-home-tab"
                       data-toggle="pill" role="tab" aria-controls="v-pills-home" aria-selected="true"'.
                        ($link === 'booked' ? ' style="background-color:#ccc"' : '') . '>
                       <i class="bx bx-buildings"></i> My Bookings
                    </a>
                    <a href="'.route('user_payment').'" class="nav-link" id="v-pills-home-tab"
                       data-toggle="pill" role="tab" aria-controls="v-pills-home" aria-selected="true"'.
                        ($link === 'payment' ? ' style="background-color:#ccc"' : '') . '>
                       <i class="bx bx-coin"></i> Payments
                    </a>
                    <a href="'.route('contracts.custom').'" class="nav-link" id="v-pills-home-tab"
                       data-toggle="pill" role="tab" aria-controls="v-pills-home" aria-selected="true"'.
                        ($link === 'contract' ? ' style="background-color:#ccc"' : '') . '>
                       <i class="bx bxs-file-doc"></i> Contracts
                    </a>
                    <a href="'.route('user_profile').'" class="nav-link" id="v-pills-home-tab"
                       data-toggle="pill" role="tab" aria-controls="v-pills-home" aria-selected="true"'.
                        ($link === 'profile' ? ' style="background-color:#ccc"' : '') . '><i
                            class="bx bx-user-circle"></i> My Profile
                    </a>
                    <a href="'.route('user_change_password').'" class="nav-link" id="v-pills-home-tab"
                       data-toggle="pill" role="tab" aria-controls="v-pills-home" aria-selected="true"'.
                        ($link === 'password' ? ' style="background-color:#ccc"' : '') . '><i
                            class="bx bx-key"></i> Change Password
                    </a>
                    <a href="'.route('logout').'" class="nav-link" id="v-pills-home-tab" data-toggle="pill"
                       role="tab" aria-controls="v-pills-home" aria-selected="true"><i
                            class="bx bx-power-off"></i> Logout
                    </a>
                </div>';
    }
}

if (!function_exists('availablePlots')){
    function availablePlots(){
        return Plot::where(['status'=>'available', 'for_sale'=>1])->get();
    }
}

if (!function_exists('socialLinks')){
    function socialLinks(){
        return SocialLink::where(['show_on_website'=>1])->get();
    }
}

if (!function_exists('moneyUnit')){
    function moneyUnit($amount, $currency = 'TZS'): string
    {
        if ($amount >= 1000000000) {
            $formatted = number_format($amount / 1000000000, 1) . 'B';
        } elseif ($amount >= 1000000) {
            $formatted = number_format($amount / 1000000, 1) . 'M';
        } elseif ($amount >= 1000) {
            $formatted = number_format($amount / 1000, 1) . 'K';
        } else {
            $formatted = number_format($amount, 0);
        }

        return $currency . ' ' . $formatted;
    }
}

if (!function_exists('numberUnit')){
    function numberUnit($value){

        if ($value >= 1000000000) {
            $formatted = number_format($value / 1000000000, 1) . 'B';
        } elseif ($value >= 1000000) {
            $formatted = number_format($value / 1000000, 1) . 'M';
        } elseif ($value >= 1000) {
            $formatted = number_format($value / 1000, 1) . 'K';
        } else {
            $formatted = number_format($value, 0);
        }

        return $formatted;
    }
}

if (!function_exists('sanitizeDateRange')){
    function sanitizeDateRange($fromDate, $toDate)
    {
        if (!$fromDate || !$toDate) {
            return [null, null];
        }

        $start = Carbon::parse($fromDate)->startOfDay();
        $end   = Carbon::parse($toDate)->endOfDay();

        //swap the dates if user inputs in a wrong order
        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        return [$start, $end];
    }
}

if (!function_exists('dateOnly')){
    function dateOnly($fromDate, $toDate)
    {
        if (!$fromDate || !$toDate) {
            return [null, null];
        }

        // Parse both dates
        $start = Carbon::parse($fromDate);
        $end   = Carbon::parse($toDate);

        // Swap if user inputs in reverse order
        if ($start->gt($end)) {
            [$start, $end] = [$end, $start];
        }

        // Return pure date strings (Y-m-d) for DATE columns
        return [$start->toDateString(), $end->toDateString()];
    }
}

if (!function_exists('getRevenue')){
    function getRevenue($fromDate, $toDate, $area = null){
        $totalRevenue = 0;

        $paymentDues = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', dateOnly($fromDate, $toDate))
            ->whereIn('status', ['pending', 'partial','paid'])
            ->when($area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            })->get();

        foreach($paymentDues as $due){
            $totalRevenue += $due->amount;
        }

        return $totalRevenue;
    }
}

if (!function_exists('getCollections')){
    function getCollections($fromDate, $toDate, $area = null){
        $totalCollections = 0;

        $paymentDues = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', dateOnly($fromDate, $toDate))
            ->whereIn('status', ['pending', 'partial','paid'])
            ->when($area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            })->get();

        foreach($paymentDues as $due){
            $totalCollections += $due->amount_paid;
        }

        return $totalCollections;
    }
}

if (!function_exists('soldOut')){
    function soldOut($fromDate, $toDate, $area = null){

        return Booking::with('bookingPlot')
            ->whereIn('status', ['approved'])
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->when($area ?: null, function ($x, $areaId) {
                $x->whereHas('bookingPlot', fn($y) => $y->where('area_id', $areaId));
            })->count();
    }
}
