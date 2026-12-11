<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ @$company->company_name }}</title>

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
    <link href="{{ asset('assets2/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets2/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets2/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet"/>


    <link href="{{ asset('assets2/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
          type="text/css">
    <link href="{{ asset('assets2/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
          type="text/css">


    <link href="{{ asset('assets2/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets2/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet"/>
    <link href="{{ asset('assets2/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet"/>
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
    <!-- Lobibox JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets2/plugins/notifications/js/lobibox.min.js') }}"></script>


    <!--=====  JS SCRIPT LINK =======-->
    <script src="{{ asset('assets/js/plugins/jquery-3-7-1.min.js') }}"></script>

    <style>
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

        .custom-card {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .tab-buttons .tab-btn, {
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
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

        h5 {
            color: #598a3d !important;
        }

        h2 {
            color: #E12029 !important;
        }

        #search-sale{
            background-color: #E12029 !important;
            color: white !important;
        }

        .theme-btn4, .theme-btn1, .tab-btn {
            background-color: #E12029 !important;
            color: white !important;
        }

        .nav-wrapper {
            overflow-x: auto;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE 10+ */
        }

        .nav-wrapper::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }

        .footer3-section-area {
            background-color: #E12029 !important;
        }

        .footer-top-section {
            background-color: #E12029 !important;

        }

        .footer-content {
            color: #fff !important;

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
            background: #E12029;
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
            background: #E12029;
            padding: 16px 40px;
            display: inline-block;
            border: none;
            outline: none;
            display: flex;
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
            background: #E12029;
            padding: 16px 40px;
            display: inline-block;
            border: none;
            outline: none;
            display: flex;
            align-items: center;
            border-radius: 8px;
            width: 150px;
            height: 52px;
        }

        /* 1) Ensure <li> itself does not have large padding */
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li {
            padding: 0;            /* remove hoverable padding on li */
        }

        /* 2) Put padding on the <a> only (so only the visible link receives hover) */
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li > a {
            display: inline-block; /* makes padding affect link only */
            padding: 12px 18px;    /* adjust to your design */
        }

        /* 3) Neutralize the old rule that colors link on li:hover (override it) */
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li:hover > a {
            color: inherit !important;
        }

        /* 4) Apply desired color only when the <a> itself is hovered */
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li > a:hover {
            color: #E12029 !important;
        }

        /* 5) If your menu uses underline/after pseudo, make it respond to a:hover */
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li > a::after,
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li > a::before {
            pointer-events: none; /* avoid pseudo-elements catching pointer */
        }
        .homepage2-body .header-area.homepage2 .header-elements .main-menu ul li > a:hover::after {
            visibility: visible;
            opacity: 1;
            transform: none;
            background:#E12029;
        }


    </style>
</head>

<body class="homepage2-body">

<!--===== PRELOADER STARTS =======-->
<div class="preloader">
    <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon"><img src="{{ asset('assets/img/logo/amani-town-logo.PNG') }}" alt="housebox"></div>
    </div>
</div>
<!--===== PRELOADER ENDS =======-->

<!--===== PROGRESS STARTS=======-->
<div class="paginacontainer">
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
        </svg>
    </div>
</div>
<!--===== PROGRESS ENDS=======-->

<!--===== SEARCHBAR STARTS=======-->
<div class="header-search-form-wrapper">
    <div class="tx-search-close tx-close"><i class="fa-solid fa-xmark"></i></div>
    <div class="header-search-container">
        <form role="search" class="search-form">
            <input type="search" class="search-field" placeholder="Search …" value="" name="s">
            <button type="submit" class="search-submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path
                        d="M13.7955 13.8111L19 19M16 8.5C16 12.6421 12.6421 16 8.5 16C4.35786 16 1 12.6421 1 8.5C1 4.35786 4.35786 1 8.5 1C12.6421 1 16 4.35786 16 8.5Z"
                        stroke="#030E0F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </form>
    </div>
</div>
<div class="body-overlay"></div>
<!--===== SEARCHBAR STARTS=======-->

<!--=====HEADER START=======-->
<header>
    <div class="header-area homepage2 header header-sticky d-none d-lg-block " id="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-elements">
                        <div class="site-logo">
                            <a href="{{ route('home') }}"><img src="{{ asset('assets/img/logo/amani-town-logo.PNG') }}" style="" alt="amanitown"></a>
                        </div>
                        <div class="main-menu">
                            <ul>
                                <li><a href="{{ route('home') }}" class="plus">Home </a></li>
                                <li><a href="{{ route('about_us') }}" class="plus">About Us </a></li>
{{--                                <li><a href="{{ route('services') }}" class="plus">Services </a></li>--}}
                                <li><a href="{{ route('plots') }}" class="plus">Book Plots </a></li>
                                <li><a href="{{ route('news') }}" class="plus">News </a></li>
                                <li><a href="{{ route('contact_us') }}" class="plus">Contact Us </a></li>

                            </ul>
                        </div>
                        <div class="btn-area">

                            <div class="search-icon user-dropdown-wrapper">
                                @if(Auth::check())
                                    <a class="circle-button user-icon"
                                       href="javascript:;">
                                        <!-- SVG icon -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                             viewBox="0 0 14 14" fill="none">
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
                                                    <rect width="14" height="14" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </a>

                                    <div class="user-dropdown-panel">
                                        <a href="{{ Auth::user()->user_type === 'customer' ? route('user_dashboard') : route('dashboard') }}"
                                           class="dropdown-link">Dashboard</a>
                                        <a href="{{ route('logout') }}" class="dropdown-link">Logout</a>
                                    </div>
                                @else

                                    <a href="{{ route('login') }}" class="theme-btn4">Login / Register<span
                                            class="arrow1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                                width="24" height="24" fill="currentColor">
          <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
        </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                               height="24" fill="currentColor">
          <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
        </svg></span></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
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
    </style>
</header>
<!--=====HEADER END =======-->

<!--===== MOBILE HEADER STARTS =======-->
<div class="mobile-header mobile-header3 d-block d-lg-none">
    <div class="container-fluid">
        <div class="col-12">
            <div class="mobile-header-elements">
                <div class="mobile-logo">
                    <a href="{{ route('home') }}"><img src="{{ asset('storage/'.@$company->logo) }}" width="100%"
                                                       alt="logo"></a>
                </div>
                <div class="mobile-right d-flex gap-1 align-items-center">
                    <div class="search-icon user-dropdown-wrapper">
                        @if(Auth::check())
                            <a class="circle-button user-icon"
                               href="{{ Auth::user()->user_type === 'customer' ? route('user_dashboard') : route('dashboard') }}">
                                <!-- SVG icon -->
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
                                            <rect width="14" height="14" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>

                            <div class="user-dropdown-panel">
                                <a href="{{ Auth::user()->user_type === 'customer' ? route('user_dashboard') : route('dashboard') }}"
                                   class="dropdown-link">Dashboard</a>
                                <a href="{{ route('logout') }}" class="dropdown-link">Logout</a>
                            </div>
                        @endif
                    </div>

                    <div class="mobile-nav-icon dots-menu">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 4H21V6H3V4ZM7 19H21V21H7V19ZM3 14H21V16H3V14ZM7 9H21V11H7V9Z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobile-sidebar mobile-sidebar3">
    <div class="logosicon-area">
        <div class="logos">
            <img src="{{ asset('assets/img/logo/logo3.png') }}" alt="housebox">
        </div>
        <div class="menu-close">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M10.5859 12L2.79297 4.20706L4.20718 2.79285L12.0001 10.5857L19.793 2.79285L21.2072 4.20706L13.4143 12L21.2072 19.7928L19.793 21.2071L12.0001 13.4142L4.20718 21.2071L2.79297 19.7928L10.5859 12Z"></path>
            </svg>
        </div>
    </div>
    <div class="mobile-nav mobile-nav1">
        <ul class="mobile-nav-list nav-list1">
            <li><a href="{{ route('home') }}" class="plus">Home </a></li>
            <li><a href="{{ route('about_us') }}" class="plus">About Us </a></li>
{{--            <li><a href="{{ route('services') }}" class="plus">Services </a></li>--}}
            <li><a href="{{ route('plots') }}" class="plus">Book Plots </a></li>
            <li><a href="{{ route('news') }}" class="plus">News </a></li>
            <li><a href="{{ route('contact_us') }}" class="plus">Contact Us </a></li>
        </ul>

        <div class="allmobilesection">
            <?php if(Auth::check()) {?>
            <a href="{{ route('login') }}" class="theme-btn4">Login / Register<span class="arrow1"><svg
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                        fill="currentColor">
              <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
            </svg></span><span class="arrow2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24"
                                                   height="24" fill="currentColor">
              <path d="M12 13H4V11H12V4L20 12L12 20V13Z"></path>
            </svg></span></a>
            <?php }?>
            <div class="single-footer" hidden>
                <h3>Contact Info</h3>
                <div class="footer1-contact-info">
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M21 16.42V19.9561C21 20.4811 20.5941 20.9167 20.0705 20.9537C19.6331 20.9846 19.2763 21 19 21C10.1634 21 3 13.8366 3 5C3 4.72371 3.01545 4.36687 3.04635 3.9295C3.08337 3.40588 3.51894 3 4.04386 3H7.5801C7.83678 3 8.05176 3.19442 8.07753 3.4498C8.10067 3.67907 8.12218 3.86314 8.14207 4.00202C8.34435 5.41472 8.75753 6.75936 9.3487 8.00303C9.44359 8.20265 9.38171 8.44159 9.20185 8.57006L7.04355 10.1118C8.35752 13.1811 10.8189 15.6425 13.8882 16.9565L15.4271 14.8019C15.5572 14.6199 15.799 14.5573 16.001 14.6532C17.2446 15.2439 18.5891 15.6566 20.0016 15.8584C20.1396 15.8782 20.3225 15.8995 20.5502 15.9225C20.8056 15.9483 21 16.1633 21 16.42Z"></path>
                            </svg>
                        </div>
                        <div class="contact-info-text">
                            <a href="tel:+3(924)4596512">+3(924)4596512</a>
                        </div>
                    </div>

                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM12.0606 11.6829L5.64722 6.2377L4.35278 7.7623L12.0731 14.3171L19.6544 7.75616L18.3456 6.24384L12.0606 11.6829Z"></path>
                            </svg>
                        </div>
                        <div class="contact-info-text">
                            <a href="mailto:info@example.com">info@example.com</a>
                        </div>
                    </div>

                    <div class="single-footer">
                        <h3>Our Location</h3>

                        <div class="contact-info-single">
                            <div class="contact-info-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M18.364 17.364L12 23.7279L5.63604 17.364C2.12132 13.8492 2.12132 8.15076 5.63604 4.63604C9.15076 1.12132 14.8492 1.12132 18.364 4.63604C21.8787 8.15076 21.8787 13.8492 18.364 17.364ZM12 15C14.2091 15 16 13.2091 16 11C16 8.79086 14.2091 7 12 7C9.79086 7 8 8.79086 8 11C8 13.2091 9.79086 15 12 15ZM12 13C10.8954 13 10 12.1046 10 11C10 9.89543 10.8954 9 12 9C13.1046 9 14 9.89543 14 11C14 12.1046 13.1046 13 12 13Z"></path>
                                </svg>
                            </div>
                            <div class="contact-info-text">
                                <a href="mailto:info@example.com">55 East Birchwood Ave.Brooklyn, <br> New York
                                    11201,United States</a>
                            </div>
                        </div>

                    </div>
                    <div class="single-footer">
                        <h3>Social Links</h3>

                        <div class="social-links-mobile-menu">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== MOBILE HEADER STARTS =======-->
