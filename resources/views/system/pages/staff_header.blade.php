<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ @$company->company_name }}| Staff Dashboard</title>
    <!--favicon-->
    <link rel="icon" href="{{ asset('assets2/images/favicon.png') }}" type="image/png"/>
    <!-- Vector CSS -->
    {{--	<link href="{{ asset('assets2/plugins/vectormap/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet" />--}}
{{--    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>--}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    <!--plugins-->
    <link href="{{ asset('assets2/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets2/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets2/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet"/>

    <link href="{{ asset('assets2/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
          type="text/css">
    <link href="{{ asset('assets2/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
          type="text/css">

    <!-- loader-->
    <link href="{{ asset('assets2/css/pace.min.css') }}" rel="stylesheet"/>
    <script src="{{ asset('assets2/js/pace.min.js') }}"></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/bootstrap.min.css') }}"/>
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600&family=Roboto&display=swap"/>
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/icons.css') }}"/>
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/app.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets2/css/dark-sidebar.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets2/css/dark-theme.css') }}"/>

    <!-- Lobibox CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/plugins/notifications/css/lobibox.min.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

    <!-- Lobibox JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets2/plugins/notifications/js/lobibox.min.js') }}"></script>
    <!-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script> -->
    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        #map { height: 80vh; width: 100%; }
        .plot-popup { font-size: 14px; line-height: 1.3; }
        .plot-badge { display:inline-block; padding:2px 6px; border-radius:4px; background:#eee; }
    </style>
    <style>
        .legend {
            background:#fff; padding:8px 10px; border-radius:8px;
            box-shadow:0 1px 6px rgba(0,0,0,.15);
            font:12px/1.3 system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }
        .legend-title { font-weight:600; margin-bottom:6px; }
        .legend-row { display:flex; align-items:center; gap:8px; margin:4px 0; transition:opacity .15s; }
        .legend i { width:14px; height:14px; border-radius:3px; border:1px solid rgba(0,0,0,.3); display:inline-block; }
        .legend-row.active span { font-weight:600; }
    </style>
    <style>
        #editor {
            min-height: 300px; /* Use min-height for better flexibility */
        }
    </style>
    <style>
        .main-item {
            padding: 10px;
            background-color: #fff;
            width: 100%;
        }

        .background-masker {
            background-color: #fff;
            position: absolute;
        }

        .btn-divide-left {
            top: 0;
            left: 25%;
            height: 100%;
            width: 5%;
        }

        @keyframes placeHolderShimmer {
            0% {
                background-position: -800px 0
            }
            100% {
                background-position: 800px 0
            }
        }

        .animated-background {
            animation-duration: 2s;
            animation-fill-mode: forwards;
            animation-iteration-count: infinite;
            animation-name: placeHolderShimmer;
            animation-timing-function: linear;
            background-color: #f6f7f8;
            background: linear-gradient(to right, #eeeeee 8%, #bbbbbb 18%, #eeeeee 33%);
            background-size: 800px 104px;
            height: 70px;
            position: relative;
        }

        .static-background {
            background-color: #f6f7f8;
            background-size: 800px 104px;
            height: 70px;
            position: relative;
            margin-bottom: 20px;
        }

        .shared-dom {
            width: 800px;
            height: 110px;
        }
        .sub-rect {
            border-radius: 100%;
            width: 70px;
            height: 70px;
            float: left;
            margin: 20px 20px 20px 0;
        }
        .pure-background {
            background-color: #eee;
        }

        .css-dom:empty {
            width: 100%;
            height: 220px;
            border-radius: 6px;
            box-shadow: 0 10px 45px rgba(0, 0, 0, .2);
            background-repeat: no-repeat;
            margin-top: 20px;

            background-image:
                radial-gradient(circle 16px, lightgray 99%, transparent 0),
                linear-gradient(lightgray, lightgray),
                linear-gradient(lightgray, lightgray),
                linear-gradient(lightgray, lightgray),
                linear-gradient(lightgray, lightgray),
                linear-gradient(#fff, #fff);

            background-size:
                32px 32px,
                200px 32px,
                180px 32px,
                230px 16px,
                100% 40px,
                280px 100%;

            background-position:
                24px 30px,
                66px 30px,
                24px 90px,
                24px 142px,
                0 180px,
                0 0;
        }
    </style>

    <style>
        /* Hide things on print */
        .no-print { display: inline-block; }
        .print-only { display: none; }

        @media print {
            @page { size: A4 portrait; margin: 12mm; } /* adjust as you like */

            /* Hide everything by default */
            body * { visibility: hidden; }

            /* Show only print-area content */
            #print-area, #print-area * { visibility: visible; }
            #print-area { position: absolute; left: 0; top: 0; width: 100%; }

            /* Hide UI controls on print */
            .no-print, .no-print * { display: none !important; }

            /* Repeat table headers on each page (browser-dependent) */
            table { page-break-inside: auto; }
            thead { display: table-header-group; }
            tfoot { display: table-footer-group; }

            /* Show print-only bits (e.g., header with range/date) */
            .print-only { display: inline !important; }
        }

        /* Optional helpers */
        .page-break { page-break-before: always; break-before: page; }
        .avoid-break { page-break-inside: avoid; }
    </style>

    <script>
        function printReport() {
            window.print();
        }
    </script>
</head>

<body>
<!-- wrapper -->
<div class="wrapper">
    <!--sidebar-wrapper-->
    <div class="sidebar-wrapper" data-simplebar="true">
        <div class="sidebar-header">
            <div class="">
                <img src="{{ asset('storage/'.@$company->logo) }}" width="90%" class="" alt=""/>
            </div>
            <div>
                <!-- <h4 class="logo-text">Syndash</h4> -->
            </div>
            <a href="javascript:;" class="toggle-btn ms-auto"> <i class="bx bx-menu"></i>
            </a>
        </div>
        <!--navigation-->
        <ul class="metismenu" id="menu">
            <li>
                <a href="{{ route('dashboard') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-home-alt"></i>
                    </div>
                    <div class="menu-title">Dashboard</div>
                </a>
            </li>

            @canPerm('users.view|roles.view|permissions.view')
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class="bx bx-group"></i></div>
                    <div class="menu-title">User Management</div>
                </a>
                <ul>
                    @canPerm('users.view')
                    <li><a href="{{ route('users.index') }}"><i class="bx bx-right-arrow-alt"></i>Users</a></li>
                    @endcanPerm

                    @canPerm('roles.view')
                    <li><a href="{{ route('rbac.index') }}"><i class="bx bx-right-arrow-alt"></i>Roles</a></li>
                    @endcanPerm

                    @canPerm('permissions.view')
                    <li><a href="{{ route('rbac.permissions.index') }}"><i class="bx bx-right-arrow-alt"></i>Permissions</a></li>
                    @endcanPerm
                </ul>
            </li>
            @endcanPerm

{{--            <li>--}}
{{--                <a href="javascript:;" class="has-arrow">--}}
{{--                    <div class="parent-icon"><i class="bx bx-library"></i></div>--}}
{{--                    <div class="menu-title">Module Management</div>--}}
{{--                </a>--}}
{{--                <ul>--}}
{{--                    <li> <a href="{{ route('modules.index') }}"><i class="bx bx-right-arrow-alt"></i>Modules</a></li>--}}
{{--                    <li> <a href="{{ route('submodules.index') }}"><i class="bx bx-right-arrow-alt"></i>Submodules</a></li>--}}
{{--                </ul>--}}
{{--            </li>--}}

            <li>
                <a href="{{ route('home') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-globe"></i>
                    </div>
                    <div class="menu-title">Visit Website</div>
                </a>
            </li>

            @canPerm('bookings.view')
            <li>
                <a href="{{ route('bookings') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-book-reader"></i>
                    </div>
                    @php $booking = pendingBooking() @endphp
                    <div class="menu-title">Bookings @if($booking->count()) <span class="badge bg-danger p-1 rounded">{{ $booking->count() }} pending</span> @endif</div>
                </a>
            </li>
            @endcanPerm

            @canPerm('payments.view')
            <li>
                <a href="{{ route('payments') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-money"></i>
                    </div>
                    @php $payment = pendingPayment() @endphp
                    <div class="menu-title">Payments @if($payment->count()) <span class="badge bg-danger p-1 rounded">{{ $payment->count() }} pending</span> @endif</div>
                </a>
            </li>
            @endcanPerm

            @canPerm('contracts.view')
            <li>
                <a href="{{ route('contracts') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-money"></i>
                    </div>
                    @php $contract = pendingContract() @endphp
                    <div class="menu-title">Contracts @if($contract->count()) <span class="badge bg-danger p-1 rounded">{{ $contract->count() }} pending</span> @endif</div>
                </a>
            </li>
            @endcanPerm

            @canPerm('plots.view')
            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon icon-color-11"><i class="bx bx-buildings"></i>
                    </div>
                    <div class="menu-title">Plots</div>
                </a>
                <ul>
{{--                    <li><a href="{{ route('add_plot') }}"><i class="bx bx-right-arrow-alt"></i>Add Plot</a>--}}
{{--                    </li>--}}
                    <li><a href="{{ route('plot_category') }}"><i class="bx bx-right-arrow-alt"></i>Plot Categories</a></li>
                    <li><a href="{{ route('plot_area') }}"><i class="bx bx-right-arrow-alt"></i>Plot Areas</a></li>
                    <li><a href="{{ route('plot_list') }}"><i class="bx bx-right-arrow-alt"></i>Plot List</a></li>
{{--                    <li><a href="{{ route('layers.upload') }}"><i class="bx bx-right-arrow-alt"></i>Upload Layers</a></li>--}}
                </ul>
            </li>
            @endcanPerm

{{--            <li>--}}
{{--                <a class="has-arrow" href="javascript:;">--}}
{{--                    <div class="parent-icon icon-color-11"><i class="bx bx-coin"></i>--}}
{{--                    </div>--}}
{{--                    <div class="menu-title">Sales</div>--}}
{{--                </a>--}}
{{--                <ul>--}}
{{--                    <li><a href="{{ route('pending_booking') }}"><i class="bx bx-right-arrow-alt"></i>Visit Bookings</a></li>--}}
{{--                    <li><a href="{{ route('approved_booking') }}"><i class="bx bx-right-arrow-alt"></i>Plot Selling</a></li>--}}
{{--                    <li><a href="{{ route('plot_payment') }}"><i class="bx bx-right-arrow-alt"></i>Plot Payment</a></li>--}}
{{--                </ul>--}}
{{--            </li>--}}

            @canPerm('users.view')
            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon icon-color-11"><i class="bx bx-group"></i>
                    </div>
                    <div class="menu-title">Customers</div>
                </a>
                <ul>
                    <li><a href="{{ route('customer_list') }}"><i class="bx bx-right-arrow-alt"></i>Customers List </a>
                    </li>
                <!--<li> <a href="{{ route('approved_booking') }}"><i class="bx bx-right-arrow-alt"></i>Approved Bookings</a>-->
                    <!--</li>-->
                <!--<li> <a href="{{ route('plot_payment') }}"><i class="bx bx-right-arrow-alt"></i>Plot Payment</a>-->
                    <!--</li>-->
                </ul>
            </li>
            @endcanPerm

            @canPerm('news.view|news.create')
            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon icon-color-11"><i class="bx bx-file"></i>
                    </div>
                    <div class="menu-title">News</div>
                </a>
                <ul>
                    @canPerm('news.create')
                    <li><a href="{{ route('add_news') }}"><i class="bx bx-right-arrow-alt"></i>Add News</a></li>
                    @endcanPerm
                    @canPerm('news.view')
                    <li><a href="{{ route('news_list') }}"><i class="bx bx-right-arrow-alt"></i>News List</a></li>
                    @endcanPerm
                <!--<li> <a href="{{ route('plot_list') }}"><i class="bx bx-right-arrow-alt"></i>Plot List</a>
						</li> -->
                </ul>
            </li>
            @endcanPerm

            @canPerm('sales-revenue.view|sales-collection.view|payment-due.view|application-fee.view|activity-report.view')
            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon icon-color-11"><i class="bx bx-file"></i></div>
                    <div class="menu-title">Reports</div>
                </a>
                <ul>
                    @canPerm('sales-revenue.view')
                    <li><a href="{{ route('reports.revenue') }}"><i class="bx bx-right-arrow-alt"></i>Sales Revenue</a></li>
                    @endcanPerm
                    @canPerm('sales-collection.view')
                    <li><a href="{{ route('reports.sales') }}"><i class="bx bx-right-arrow-alt"></i>Sales Collection</a></li>
                    @endcanPerm
                    @canPerm('payment-due.view')
                    <li><a href="{{ route('reports.payment-due') }}"><i class="bx bx-right-arrow-alt"></i>Payment Due</a></li>
                    @endcanPerm
                    @canPerm('application-fee.view')
                    <li><a href="{{ route('reports.application-fee') }}"><i class="bx bx-right-arrow-alt"></i>Application Fee</a></li>
                    @endcanPerm
                    @canPerm('activity-report.view')
                    <li><a href="{{ route('reports.activity-report') }}"><i class="bx bx-right-arrow-alt"></i>Activity Report</a></li>
                    @endcanPerm
                </ul>
            </li>
            @endcanPerm

            @canPerm('general-setting.view|pricing-structure.view|payment-accounts.view|payment-schedule.view|contract-witness.view|social-links.view')
            <li>
                <a class="has-arrow" href="javascript:;">
                    <div class="parent-icon icon-color-11"><i class="bx bx-file"></i>
                    </div>
                    <div class="menu-title">Settings</div>
                </a>
                <ul>
                    @canPerm('general-setting.view')
                    <li><a href="{{ route('general_setting') }}"><i class="bx bx-right-arrow-alt"></i>General Setting</a></li>
                    @endcanPerm

{{--                    <li>--}}
{{--                        <a href="{{ route('settings.payment-methods') }}"><i class="bx bx-right-arrow-alt"></i>Payment Methods</a>--}}
{{--                    </li>--}}

                    @canPerm('pricing-structure.view')
                    <li><a href="{{ route('settings.price-structures') }}"><i class="bx bx-right-arrow-alt"></i>Pricing Structure</a></li>
                    @endcanPerm

                    @canPerm('payment-accounts.view')
                    <li><a href="{{ route('settings.payment-accounts') }}"><i class="bx bx-right-arrow-alt"></i>Payment Accounts</a></li>
                    @endcanPerm

                    @canPerm('payment-schedule.view')
                    <li><a href="{{ route('settings.payment-schedules') }}"><i class="bx bx-right-arrow-alt"></i>Payment Schedule</a></li>
                    @endcanPerm

                    @canPerm('contract-witness.view')
                    <li><a href="{{ route('settings.contract-witnesses') }}"><i class="bx bx-right-arrow-alt"></i>Contract Witnesses</a></li>
                    @endcanPerm

                    @canPerm('social-links.view')
                    <li><a href="{{ route('socials.index') }}"><i class="bx bx-right-arrow-alt"></i>Social Links</a></li>
                    @endcanPerm

                    @canPerm('terms.view')
                    <li><a href="{{ route('terms.index') }}"><i class="bx bx-right-arrow-alt"></i>Terms & Offers</a></li>
                    @endcanPerm
{{--                    <li>--}}
{{--                        <a href="{{ route('settings.bank-accounts') }}"><i class="bx bx-right-arrow-alt"></i>Bank Accounts</a>--}}
{{--                    </li>--}}
                </ul>
            </li>
            @endcanPerm

            @canPerm('communications.create')
            <li>
                <a href="{{ route('communications.index') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-user-circle"></i></div>
                    <div class="menu-title">Communicate</div>
                </a>
            </li>
            @endcanPerm

            <li>
                <a href="{{ route('profile') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-user-circle"></i></div>
                    <div class="menu-title">My Profile</div>
                </a>
            </li>
            <li>
                <a href="{{ route('change_password') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-key"></i>
                    </div>
                    <div class="menu-title">Change Password</div>
                </a>
            </li>
            <li>
                <a href="{{ route('logout') }}">
                    <div class="parent-icon icon-color-4"><i class="bx bx-power-off"></i>
                    </div>
                    <div class="menu-title">Logout</div>
                </a>
            </li>

        </ul>
        <!--end navigation-->
    </div>
    <!--end sidebar-wrapper-->
    <!--header-->
    <header class="top-header">
        <nav class="navbar navbar-expand">
            <div class="left-topbar d-flex align-items-center">
                <a href="javascript:;" class="toggle-btn"> <i class="bx bx-menu"></i>
                </a>
            </div>

            <div class="right-topbar ms-auto">
                <ul class="navbar-nav">
                    <li class="nav-item search-btn-mobile">
                        <a class="nav-link position-relative" href="javascript:;"> <i
                                class="bx bx-search vertical-align-middle"></i>
                        </a>
                    </li>

                    <li class="nav-item dropdown dropdown-lg">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative"
                           href="javascript:;" data-bs-toggle="dropdown"> <i
                                class="bx bx-bell vertical-align-middle"></i>
                            <span class="msg-count"></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="javascript:;">
                                <div class="msg-header">
                                    <h6 class="msg-header-title"></h6>
                                    <p class="msg-header-subtitle"> Notifications</p>
                                </div>
                            </a>
                            <div class="header-notifications-list">
                                <!--<a class="dropdown-item" href="javascript:;">-->
                                <!--	<div class="d-flex align-items-center">-->
                                <!--		<div class="notify bg-light-primary text-primary"><i class="bx bx-group"></i>-->
                                <!--		</div>-->
                                <!--		<div class="flex-grow-1">-->
                                <!--			<h6 class="msg-name">New Customers<span class="msg-time float-end">14 Sec-->
                                <!--				ago</span></h6>-->
                                <!--			<p class="msg-info">5 new user registered</p>-->
                                <!--		</div>-->
                                <!--	</div>-->
                                <!--</a>-->
                                <a class="dropdown-item" href="{{ route('pending_booking') }}">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-danger text-danger"><i class="bx bx-cart-alt"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Pending Bookings
                                                <span class="msg-time float-end">0 </span></h6>
                                                <!--<span class="msg-count">8</span></h6>-->

                                                <!--<p class="msg-info">You have recived new orders</p>-->
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="{{ route('plot_payment') }}">
                                    <div class="d-flex align-items-center">
                                        <div class="notify bg-light-warning text-warning"><i class="bx bx-coin"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="msg-name">Pending Payments
                                                <span class="msg-time float-end">0 </span></h6>
                                                <!--<span class="msg-count">8</span></h6>-->

                                                <!--<p class="msg-info">You have recived new orders</p>-->
                                        </div>
                                    </div>
                                </a>

                            </div>
                            <!--<a href="javascript:;">-->
                            <!--	<div class="text-center msg-footer">View All Notifications</div>-->
                            <!--</a>-->
                        </div>
                    </li>
                    <li class="nav-item dropdown dropdown-user-profile">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="javascript:;"
                           data-bs-toggle="dropdown">
                            <div class="d-flex user-box align-items-center">
                                <div class="user-info">
                                    <p class="user-name mb-0">{{ Auth::user()->fname }} {{ Auth::user()->lname }}</p>
                                    <!-- <p class="designattion mb-0">Available</p> -->
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14"
                                     fill="none">
                                    <g clip-path="url(#clip0_4104_7939)">
                                        <path
                                            d="M7 0C4.96456 0 3.30859 1.65596 3.30859 3.69141C3.30859 5.72685 4.96456 7.38281 7 7.38281C9.03544 7.38281 10.6914 5.72685 10.6914 3.69141C10.6914 1.65596 9.03544 0 7 0Z"
                                            fill="#073B3A"/>
                                        <path
                                            d="M11.5928 9.79439C10.5822 8.76824 9.24243 8.20312 7.82031 8.20312H6.17969C4.75759 8.20312 3.4178 8.76824 2.40718 9.79439C1.4015 10.8155 0.847656 12.1634 0.847656 13.5898C0.847656 13.8164 1.0313 14 1.25781 14H12.7422C12.9687 14 13.1523 13.8164 13.1523 13.5898C13.1523 12.1634 12.5985 10.8155 11.5928 9.79439Z"
                                            fill="#073B3A"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_4104_7939">
                                            <rect width="54" height="54" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                                <!-- <img src="assets/images/avatars/avatar-1.png" class="user-img" alt="user avatar"> -->
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="javascript:;"><i
                                    class="bx bx-user"></i><span>Profile</span></a>

                            <div class="dropdown-divider mb-0"></div>
                            <a class="dropdown-item" href="{{ route('logout') }}"><i
                                    class="bx bx-power-off"></i><span>Logout</span></a>
                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </header>
    <!--end header-->
