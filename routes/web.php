<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractWitnessController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KmlImportController;
use App\Http\Controllers\MapLayerController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\PaymentAccountController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PaymentScheduleSettingController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PlotController;
use App\Http\Controllers\PricingStructureController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\SubModuleController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\TitleDeedTrackingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserLookupController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;

Route::get('/', [WebsiteController::class, 'index'])->name('home');
Route::get('about_us', [WebsiteController::class, 'about_us'])->name('about_us');
Route::get('services', [WebsiteController::class, 'services'])->name('services');
Route::get('/plots', [WebsiteController::class, 'bookPlots'])->name('plots');
Route::get('/how_to', [WebsiteController::class, 'howTo'])->name('how_to');
Route::get('search_plot', [WebsiteController::class, 'search_plot'])->name('search_plot');
Route::get('news', [WebsiteController::class, 'news'])->name('news');
Route::get('news_details/{id}', [WebsiteController::class, 'news_details'])->name('news_details');
Route::get('contact_us', [WebsiteController::class, 'contact_us'])->name('contact_us');
Route::post('contact_us_request', [WebsiteController::class, 'contact_us_request'])->name('contact_us_request');
Route::get('login', [WebsiteController::class, 'login'])->name('login');
Route::get('register', [WebsiteController::class, 'register'])->name('register');
Route::post('user_login', [WebsiteController::class, 'user_login'])->name('user_login');
Route::post('user_registration', [WebsiteController::class, 'user_registration'])->name('user_registration');
Route::get('logout', [WebsiteController::class, 'logout'])->name('logout');
Route::get('forgot_password', [WebsiteController::class, 'forgot_password'])->name('forgot_password');
Route::post('get_new_password', [WebsiteController::class, 'get_new_password'])->name('get_new_password');
Route::get('verify_email', [WebsiteController::class, 'verify_email'])->name('verify_email');
Route::post('email_verification', [WebsiteController::class, 'email_verification'])->name('email_verification');
Route::get('/plots/data', [PlotController::class, 'geojson'])->name('plots.geojson');
Route::get('/plot/{id}/booking/check-out', [BookingController::class, 'checkOut'])->name('booking.check-out');
Route::get('/regions', [AddressController::class, 'regions']);
Route::get('/region/{id}/districts', [AddressController::class, 'regionDistricts']);
Route::get('/district/{id}/wards', [AddressController::class, 'districtWards']);
Route::get('/layers/area/{areaId}', [MapLayerController::class, 'layersForArea'])->name('layers.for_area');
Route::get('terms/preview/{id}', [TermsController::class, 'preview'])
    ->name('terms.preview');
Route::get('documents/stream/{path}', [TermsController::class, 'stream'])
    ->where('path', '.*')
    ->name('documents.stream');
Route::get('/ajax/plots', [PlotController::class, 'ajaxList'])
    ->name('plots.ajax');

//Test Email
Route::get('/send-mail', function () {
    Mail::raw('Hello, this is a test email. Please disregard.', function ($message) {
        $message->to([
            'a.nyahucho@agcot.co.tz',
            'anyahucho@outlook.com',
            'eliezakalaita@gmail.com',
            'elieza@privatech.co.tz',
            'abraham@nyahucho.com'
        ])->subject('Testing Email');
    });

    return response()->json([
        'status' => true,
        'message' => 'Email sent successfully'
    ]);
});

//PROTECTED ROUTES
Route::middleware(['auth:web'])->group(function () {

    //LINK STORAGE
    Route::get('/storage/link', static function (){
        Artisan::call('storage:link');
        echo 'Storage linked successfully!';
    });

    //CLEAR CACHES
    Route::get('/clear-caches', static function (){
        Artisan::call('config:cache');
        echo 'Config cached <br><br>';
        Artisan::call('config:clear');
        echo 'Config cleared <br><br>';
        Artisan::call('cache:clear');
        echo 'Cache cleared <br><br>';
        Artisan::call('route:clear');
        echo 'Route cleared <br><br>';
        Artisan::call('view:clear');
        echo 'View cleared';
    });

    // USER ROUTES
    Route::get('user_dashboard', [WebsiteController::class, 'user_dashboard'])->name('user_dashboard');
    Route::get('user_favourite_plots', [WebsiteController::class, 'user_favourite_plots'])->name('user_favourite_plots');
    Route::get('user_purchased_plots', [WebsiteController::class, 'user_purchased_plots'])->name('user_purchased_plots');
    Route::get('user_payment', [WebsiteController::class, 'user_payment'])->name('user_payment');
    Route::get('user_profile', [WebsiteController::class, 'user_profile'])->name('user_profile');
    Route::get('user_change_password', [WebsiteController::class, 'user_change_password'])->name('user_change_password');

    // ADMIN ROUTES

    //USER MANAGEMENT
    Route::resource('user-management/users', UserController::class)->except('create');

    //ROLES
    Route::get('/rbac', [RoleController::class, 'index'])->name('rbac.index');
    Route::resource('/rbac/roles', RoleController::class)->except(['show']);
    Route::resource('/rbac/permissions', PermissionController::class)->only(['index']);
    Route::post('/rbac/roles/{role}/permissions', [RoleController::class, 'syncPermissions'])
        ->name('rbac.roles.sync-permissions');
    Route::post('/rbac/users/{user}/roles', [RoleController::class, 'syncUserRoles'])
        ->name('rbac.users.sync-roles');
    Route::post('/rbac/users/{user}/role', [RoleController::class, 'assignUserRole'])
        ->name('rbac.users.assign-role');

    Route::get('/rbac/permissions', [PermissionController::class, 'index'])->name('rbac.permissions.index');
    Route::get('/rbac/permissions/create', [PermissionController::class, 'create'])->name('rbac.permissions.create');
    Route::post('/rbac/permissions', [PermissionController::class, 'store'])->name('rbac.permissions.store');
    Route::get('/rbac/permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('rbac.permissions.edit');
    Route::put('/rbac/permissions/{permission}', [PermissionController::class, 'update'])->name('rbac.permissions.update');
    Route::delete('/rbac/permissions/{permission}', [PermissionController::class, 'destroy'])->name('rbac.permissions.destroy');

    //MODULES
    Route::resource('modules', ModuleController::class)->except(['show','create']);
    Route::resource('submodules', SubModuleController::class)->except(['show','create']);

    // DASHBOARD
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart/sales', [DashboardController::class, 'salesChart'])->name('chart.sales');
    Route::post('/dashboard/all-time-stats', [DashboardController::class, 'allTimeStats']);
    Route::post('/dashboard/filter-stats', [DashboardController::class, 'filterStats']);

    // GENERAL SETTING
    Route::get('general_setting', [WebsiteController::class, 'general_setting'])->name('general_setting');
    Route::post('update_company', [WebsiteController::class, 'update_company']);

    //BANK ACCOUNTS
    Route::get('/settings/payment-methods', [PaymentMethodController::class, 'index'])->name('settings.payment-methods');
    Route::post('/settings/payment-method/add', [PaymentMethodController::class, 'store']);
    Route::get('/settings/payment-method/{id}/load', [PaymentMethodController::class, 'show']);
    Route::delete('/settings/payment-method/{id}/delete', [PaymentMethodController::class, 'destroy']);
    Route::post('/settings/payment-method/update', [PaymentMethodController::class, 'update']);
    Route::get('/settings/price-structures', [PricingStructureController::class, 'index'])->name('settings.price-structures');
    Route::get('/settings/area/{id}/fetch-prices', [PricingStructureController::class, 'fetchPrices']);
    Route::post('/settings/app-fee/store', [PricingStructureController::class, 'storeAppFee']);
    Route::post('/settings/category-price/store', [PricingStructureController::class, 'storeCategoryPrices']);
    Route::get('/settings/bank-accounts', [BankAccountController::class, 'index'])->name('settings.bank-accounts');
    Route::post('/settings/bank-account/add', [BankAccountController::class, 'store']);
    Route::get('/settings/bank-account/{id}/load', [BankAccountController::class, 'show']);
    Route::delete('/settings/bank-account/{id}/delete', [BankAccountController::class, 'destroy']);
    Route::post('/settings/bank-account/update', [BankAccountController::class, 'update']);

    //PAYMENT ACCOUNTS
    Route::get('/settings/payment-accounts', [PaymentAccountController::class, 'index'])->name('settings.payment-accounts');
    Route::post('/settings/payment-account/add', [PaymentAccountController::class, 'store']);
    Route::get('/settings/payment-account/{id}/load', [PaymentAccountController::class, 'show']);
    Route::delete('/settings/payment-account/{id}/delete', [PaymentAccountController::class, 'destroy']);
    Route::post('/settings/payment-account/update', [PaymentAccountController::class, 'update']);

    //PAYMENT SCHEDULE SETTING
    Route::get('/settings/payment-schedules', [PaymentScheduleSettingController::class, 'index'])->name('settings.payment-schedules');
    Route::get('/settings/payment-schedules/area/{id}/fetch-schedule_settings', [PaymentScheduleSettingController::class, 'show']);
    Route::post('/settings/payment-schedule/store', [PaymentScheduleSettingController::class, 'store']);

    //SOCIAL LINKS SETTING
    Route::resource('settings/socials', SocialLinkController::class)->except(['create','edit']);

    //TERMS OF SERVICE
    Route::resource('settings/terms', TermsController::class);

    // NEWS
    Route::get('add_news', [WebsiteController::class, 'add_news'])->name('add_news');
    Route::get('news_list', [WebsiteController::class, 'news_list'])->name('news_list');
    Route::post('create_news', [WebsiteController::class, 'create_news'])->name('create_news');
    Route::post('update_news', [WebsiteController::class, 'update_news'])->name('update_news');
    Route::post('delete_news', [WebsiteController::class, 'delete_news'])->name('delete_news');

    // USER PROFILE
    Route::get('profile', [WebsiteController::class, 'profile'])->name('profile');
    Route::post('update_profile', [WebsiteController::class, 'update_profile'])->name('update_profile');


    // CHANGE PASSWORD PROFILE
    Route::get('change_password', [WebsiteController::class, 'change_password'])->name('change_password');
    Route::post('update_password', [WebsiteController::class, 'update_password'])->name('update_password');


    // BOOKINGS
    Route::get('plot_details/{id}', [WebsiteController::class, 'plot_details'])->name('plot_details');
    Route::get('pending_booking', [WebsiteController::class, 'pending_booking'])->name('pending_booking');
    Route::get('approved_booking', [WebsiteController::class, 'approved_booking'])->name('approved_booking');
    Route::get('plot_payment', [WebsiteController::class, 'plot_payment'])->name('plot_payment');
    Route::post('create_booking', [WebsiteController::class, 'create_booking'])->name('create_booking');
    Route::post('manage_booking', [WebsiteController::class, 'manage_booking'])->name('manage_booking');
    Route::post('add_payment', [WebsiteController::class, 'add_payment'])->name('add_payment');
    Route::post('approve_payment', [WebsiteController::class, 'approve_payment'])->name('approve_payment');
    Route::post('reject_payment', [WebsiteController::class, 'reject_payment'])->name('reject_payment');

    Route::post('/booking/store', [BookingController::class, 'store']);
    Route::post('/booking/cost-words/update', [BookingController::class, 'updateCostWords']);
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
    Route::get('/booking/{id}/load', [BookingController::class, 'rejectBooking']);
    Route::get('/booking/{id}/schedules', [BookingController::class, 'showSchedule']);
    Route::post('/booking/approve', [BookingController::class, 'approveBooking']);
    Route::get('/booking/{id}/edit', [BookingController::class, 'showEditCostWordsForm']);
    Route::get('/booking/{id}/show-approve-form', [BookingController::class, 'showApproveBookingForm']);
    Route::post('/booking/reject', [BookingController::class, 'updateReason']);
    Route::get('/payment-schedule/{bookingId}', [BookingController::class, 'downloadPaymentSchedule'])->name('payment.schedule.download');
    Route::get('/contract', static function () {
        return view('system.pages.bookings.contract');
    });
    Route::get('/plot/{id}/book', [BookingController::class, 'showBookingForm']);
    Route::get('/booking/{id}/receive-payment', [BookingController::class, 'showReceivePaymentForm']);
    Route::get('/booking/{id}/add-discount', [BookingController::class, 'showDiscountForm']);
    Route::get('/booking/{id}/add-charge', [BookingController::class, 'showChargeForm']);
    Route::get('/booking/{booking}/edit-discount', [BookingController::class, 'showEditDiscountForm']);
    Route::post('/booking/{booking}/edit-discount', [BookingController::class, 'storeEditDiscount']);
    Route::get('/booking/{booking}/due/extension', [BookingController::class, 'showExtensionForm']);
    Route::post('/booking/{booking}/due/extension', [BookingController::class, 'storeExtension']);
    Route::delete('/booking/{booking}/discount/remove', [BookingController::class, 'removeDiscount']);
    Route::post('/booking/{booking}/add-discount', [BookingController::class, 'approveEarlySettlementDiscount']);
    Route::post('/booking/{booking}/add-charge', [BookingController::class, 'addCharge']);
    Route::post('/booking/receive-payment', [BookingController::class, 'receivePayment']);
    Route::post('/booking/internal/store', [BookingController::class, 'storeInternalBooking']);

    //PAYMENTS
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments');
    Route::post('/payment/store', [PaymentController::class, 'store']);
    Route::get('/payment/{id}/load', [PaymentController::class, 'rejectPayment']);
    Route::get('/payment/{id}/allocations', [PaymentController::class, 'showAllocations']);
    Route::post('/payment/approve', [PaymentController::class, 'approvePayment']);
    Route::get('/payment/{id}/show-approve-form', [PaymentController::class, 'showApprovePaymentForm']);
    Route::post('/payment/reject', [PaymentController::class, 'updateReason']);
    Route::get('/booking/{id}/payments', [PaymentController::class, 'paymentHistory']);
    Route::get('/booking/{id}/show-payment-form', [PaymentController::class, 'showAddPaymentForm']);

    //CONTRACTS
    Route::get('/contracts', [ContractController::class, 'index'])->name('contracts');
    Route::get('/contracts/custom-contracts', [ContractController::class, 'customContracts'])->name('contracts.custom');
    Route::get('/booking/{id}/contract/upload', [ContractController::class, 'uploadContractForm']);
    Route::post('/contract/store', [ContractController::class, 'store']);
    Route::get('/contract/{id}/download', [ContractController::class, 'downloadContract'])->name('contract.download');
    Route::get('/contract/{id}/approve', [ContractController::class, 'showApproveContract']);
    Route::get('/contract/{id}/reject', [ContractController::class, 'showRejectContract']);
    Route::post('/contract/approve', [ContractController::class, 'approveContract']);
    Route::post('/contract/reject', [ContractController::class, 'rejectContract']);

    //CONTRACT WITNESSES
    Route::get('/settings/contract-witnesses', [ContractWitnessController::class, 'index'])->name('settings.contract-witnesses');
    Route::post('/settings/contract-witness/add', [ContractWitnessController::class, 'store']);
    Route::get('/settings/contract-witness/{id}/load', [ContractWitnessController::class, 'show']);
    Route::delete('/settings/contract-witness/{id}/delete', [ContractWitnessController::class, 'destroy']);
    Route::post('/settings/contract-witness/update', [ContractWitnessController::class, 'update']);

    // CUSTOMER
    Route::get('customer_list', [WebsiteController::class, 'customer_list'])->name('customer_list');


    // PLOTS
    Route::get('plot_area', [WebsiteController::class, 'plot_area'])->name('plot_area');
    Route::post('add_area', [WebsiteController::class, 'add_area'])->name('add_area');
    Route::post('update_area', [WebsiteController::class, 'update_area'])->name('update_area');
    Route::post('delete_area', [WebsiteController::class, 'delete_area'])->name('delete_area');

    Route::get('/area/{id}/plots/import/', [PlotController::class, 'importPlots'])->name('plots.import.form');
    Route::post('/plots/import', [KmlImportController::class, 'store'])->name('plots.import');

    Route::get('plot_category', [WebsiteController::class, 'plot_category'])->name('plot_category');
    Route::post('add_category', [WebsiteController::class, 'add_category'])->name('add_category');
    Route::post('update_category', [WebsiteController::class, 'update_category'])->name('update_category');
    Route::post('delete_category', [WebsiteController::class, 'delete_category'])->name('delete_category');

    Route::get('add_plot', [WebsiteController::class, 'add_plot'])->name('add_plot');
    Route::post('create_plot', [WebsiteController::class, 'create_plot'])->name('create_plot');
    Route::post('update_plot', [WebsiteController::class, 'update_plot'])->name('update_plot');
    Route::post('save_coordinates', [WebsiteController::class, 'save_coordinates'])->name('save_coordinates');
    Route::post('delete_plot', [WebsiteController::class, 'delete_plot'])->name('delete_plot');
    Route::get('download_excel_format', [WebsiteController::class, 'download_excel_format'])->name('download_excel_format');
    Route::post('upload_plot', [WebsiteController::class, 'upload_plot'])->name('upload_plot');
    Route::get('plot_list', [WebsiteController::class, 'plot_list'])->name('plot_list');
    Route::get('/area/{id}/map', [PlotController::class, 'areaMap'])->name('area.map');
    Route::get('/plot/{id}/show-edit-form', [PlotController::class, 'showEditPlotForm']);
    Route::post('/plot/{id}/reserve', [PlotController::class, 'reservePlot']);
    Route::post('/plot/{id}/un-reserve', [PlotController::class, 'unReservePlot']);
    Route::post('/plot/update', [PlotController::class, 'updatePlot']);
    Route::post('/plots/bulk', [PlotController::class, 'bulk'])->name('plots.bulk');

    Route::get('/layers/upload', [MapLayerController::class, 'index'])->name('layers.upload');
    Route::post('/layers/upload', [MapLayerController::class, 'store'])->name('layers.upload');

    //REPORTS
    //Payment Due
    Route::get('/reports/payment-due', [ReportController::class, 'paymentDue'])->name('reports.payment-due');
    Route::post('/reports/payment-due', [ReportController::class, 'filterPaymentDue']);
    Route::post('/reports/all-time-payment-due', [ReportController::class, 'allTimePaymentDue']);
    Route::get('/reports/payment-due/export', [ReportController::class, 'paymentDueExport'])->name('reports.payment_due.export');
    //Sales Collection report
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::post('/reports/sales', [ReportController::class, 'filterSales']);
    Route::post('/reports/all-time-sales', [ReportController::class, 'allTimeSales']);
    //Sales Revenue Report
    Route::get('/reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
    Route::post('/reports/revenue', [ReportController::class, 'filterRevenue']);
    Route::post('/reports/all-time-revenue', [ReportController::class, 'allTimeRevenue']);
    Route::get('/reports/revenue/export', [ReportController::class, 'revenueExport'])->name('reports.revenue.export');
    //Application Fee Report
    Route::get('/reports/application-fee', [ReportController::class, 'applicationFeeReport'])->name('reports.application-fee');
    Route::post('/reports/application-fee', [ReportController::class, 'filterApplicationFee']);
    Route::post('/reports/all-time-applications', [ReportController::class, 'allTimeApplicationFee']);
    Route::get('/reports/activity-report', [ReportController::class, 'activityReport'])->name('reports.activity-report');

    //COMMUNICATIONS
    Route::get('/communications', [CommunicationController::class, 'index'])->name('communications.index');
    Route::get('/communications/create', [CommunicationController::class, 'create'])->name('communications.create');
    Route::post('/communications', [CommunicationController::class, 'store'])->name('communications.store');
    Route::get('/communications/{communication}', [CommunicationController::class, 'show'])->name('communications.show');
    Route::get('/communications/{communication}/status', [CommunicationController::class, 'status'])->name('communications.status');
    Route::get('/lookup/users', UserLookupController::class)->name('lookup.users');

    //CUSTOMER
    Route::get('/customer/{id}/profile', [CustomerController::class, 'profile'])->name('customer-profile');
    Route::post('/customer/add', [CustomerController::class, 'store']);
    Route::post('/customer/update', [CustomerController::class, 'update']);
    Route::post('/customer/{id}/delete', [CustomerController::class, 'destroy']);
    Route::get('/customer/{id}/export-profile', [CustomerController::class, 'exportProfile'])->name('profile.export');
    Route::post('/next-of-kin/add', [CustomerController::class, 'addNextOfKin']);
    Route::post('/next-of-kin/update', [CustomerController::class, 'updateNextOfKin']);
    Route::post('/next-of-kin/{id}/delete', [CustomerController::class, 'destroyNextOfKin']);
    //TITLE DEED TRACKING
    Route::get('/title-deed-tracking/{id}/show', [TitleDeedTrackingController::class, 'show']);
    Route::post('/title-deed-tracking/store', [TitleDeedTrackingController::class, 'store']);
});
