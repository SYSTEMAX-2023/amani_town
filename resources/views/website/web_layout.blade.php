<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ @$company->company_name ?: 'PLOT BOOKING' }}</title>

    <!--=====FAB ICON=======-->
    <link rel="shortcut icon" href="{{ asset('assets/img/logo/fav-logo3.png') }}" type="image/x-icon">

    <!--===== CSS LINK =======-->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/owlcarousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/slick-slider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/swiper-slider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">



    <!-- SYSTEM CSS -->
    <link href="{{ asset('assets2/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets2/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets2/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <!-- loader-->
    <link href="{{ asset('assets2/css/pace.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets2/js/pace.min.js') }}"></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('ssets2/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600&family=Roboto&display=swap" />
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/icons.css') }}" />
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/css/app.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets2/css/dark-sidebar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets2/css/dark-theme.css') }}" />


    <!-- Lobibox CSS -->
    <link rel="stylesheet" href="{{ asset('assets2/plugins/notifications/css/lobibox.min.css') }}">
    <!-- Lobibox JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets2/plugins/notifications/js/lobibox.min.js') }}"></script>


    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCWYTUBpnUdNtD9Smjm14wwNGCJ3-aES3M&callback=initMap" async defer></script>

    <!--=====  JS SCRIPT LINK =======-->
    <script src="{{ asset('assets/js/plugins/jquery-3-7-1.min.js') }}"></script>
    {{--    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />--}}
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

        .whatsapp-float {
            position: fixed;
            left: 20px; /* distance from the left side */
            bottom: 20px; /* distance from the bottom */
            z-index: 9999; /* stay on top of everything */
        }
        .whatsapp-float a {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #25D366; /* WhatsApp green */
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            text-decoration: none;
            font-size: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: background 0.3s;
        }
        .whatsapp-float a:hover {
            background-color: #128C7E; /* darker green on hover */
        }


        .custom-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .tab-buttons .tab-btn {
            padding: 10px 20px;
            margin: 0 5px;
            border: none;
            background-color: #e0e0e0;
            cursor: pointer;
            border-radius: 6px;
            font-weight: bold;
        }

        .tab-buttons .tab-btn.active {
            background-color: #007bff;
            color: white;
        }
        .user-dropdown-wrapper {
            position: relative;
            display: inline-block;
        }

        .circle-button.user-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            background-color: #e6f1f1;
            border-radius: 50%;
            cursor: pointer;
        }

        .user-dropdown-panel {
            display: none;
            position: absolute;
            top: 100%; /* push directly below the icon */
            right: 0;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 6px;
            padding: 10px 0;
            z-index: 1000;
            min-width: 150px;
        }

        .user-dropdown-wrapper:hover .user-dropdown-panel,
        .user-dropdown-panel:hover {
            display: block;
        }

        .dropdown-link, .logout-btn {
            display: block;
            padding: 10px 16px;
            text-decoration: none;
            color: #073B3A;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
        }

        .dropdown-link:hover, .logout-btn:hover {
            background-color: #f5f5f5;
        }
        h5{
            color:#598a3d !important;
        }

        h2{
            color:#ee582c !important;
        }
        #search-sale{
            background-color:#ee582c !important;
            color:white !important;
        }
        .theme-btn4,.theme-btn1,.tab-btn{
            background-color:#ee582c !important;
            color:white !important;
        }

        .nav-wrapper {
            overflow-x: auto;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE 10+ */
        }
        .nav-wrapper::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }
        .footer3-section-area{
            background-color:#ee582c !important;
        }
        .footer-top-section{
            background-color:#598a3d !important;

        }
        .footer-content{
            color:#fff !important;

        }

        .hero3-section-area::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.4); /* Black with 30% opacity */
            z-index: 2;
        }

        .about2-section-area .about-heading .accordion .accordion-item button:not(.collapsed)::before {
            background: #ee582c;
        }

        .properties-details2-area .details-siderbar .bg1 .list-box:hover {
            background: #598a3d;
            transition: all 0.4s;
            transform: translateY(-5px);
        }

        .properties3-section-area .property-feature-slider .tabs-btn-area ul li button.active {
            background: #598a3d;
            color: var(--ztc-text-text-1);
            transition: all 0.4s;
        }
        .properties3-section-area .property-feature-slider .tabs-btn-area ul li button {
            color: #598a3d;
            text-align: center;
            font-family: var(--ztc-family-font1);
            font-size: var(--ztc-font-size-font-s18);
            font-style: normal;
            font-weight: var(--ztc-weight-medium);
            line-height: 18px;
            text-transform: capitalize;
            border-radius: 4px;
            background: rgba(26, 71, 251, 0.1);
            padding: 16px 24px;
        }

        .others-section-area3 .property-tab-section .search-button button {
            font-family: var(--ztc-family-font1);
            font-size: var(--ztc-font-size-font-s14);
            color: var(--ztc-text-text-1);
            transition: all 0.4s;
            font-weight: var(--ztc-weight-medium);
            background: #ee582c;
            padding: 16px 40px;
            display: inline-block;
            border: none;
            outline: none;
            display: flex
        ;
            align-items: center;
            border-radius: 8px;
            width: 150px;
            height: 52px;
        }
        .others-section-area .property-tab-section .search-button button {
            font-family: var(--ztc-family-font1);
            font-size: var(--ztc-font-size-font-s14);
            color: #fff;
            transition: all 0.4s;
            font-weight: var(--ztc-weight-medium);
            background: #ee582c;
            padding: 16px 40px;
            display: inline-block;
            border: none;
            outline: none;
            display: flex
        ;
            align-items: center;
            border-radius: 8px;
            width: 150px;
            height: 52px;
        }

        .homepage3-body .header-area.homepage3 .header-elements .main-menu ul li:hover > a {
            transition:
                all 0.4s;
            color: #ee582c !important;
        }

        .homepage3-body .header-area.homepage3 .header-elements .main-menu ul li a::after {
            position: absolute;
            content: "";
            height: 2px;
            width: 0;
            left: 50%;
            bottom: -5px;
            transition:all 0.4s;
            background:#ee582c;
            visibility: hidden;
            opacity: 0;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden; /* To make sure map fits nicely within the card */
            margin: 5px;
            padding: 15px;
        }

        /* Map container should take up the full size of the card */
        .card-body {
            height: 500px; /* You can adjust the height as needed */
        }

        /* Map container */
        #map {
            height: 100%;
            width: 100%;
        }

        /* Optional: Adding some styling for the title */
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>

</head>

<body class="homepage3-body">
