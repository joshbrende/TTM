<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'TTM Group LMS - Premier AI training in South Africa. Access courses, track progress, and earn certificates. Leading AI education since 2014.')">
        <meta name="author" content="TTM Group">
        <link rel="canonical" href="{{ config('app.url') }}{{ request()->getRequestUri() }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

        <!-- Open Graph / Facebook -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ config('app.url') }}{{ request()->getRequestUri() }}">
        <meta property="og:title" content="@yield('title', config('app.name') . ' - AI Training Excellence')">
        <meta property="og:description" content="@yield('meta_description', 'Premier AI training institution in Johannesburg, South Africa. Leading AI education since 2014.')">
        <meta property="og:image" content="{{ asset('assets/img/logo-light.png') }}">
        <meta property="og:site_name" content="{{ config('app.name') }}">

        <title>@yield('title', config('app.name') . ' - AI Training Excellence')</title>

        <!-- Google fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com/">
        <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"> <!-- Body font -->
        <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@100..900&amp;display=swap" rel="stylesheet"> <!-- Secondary/Alter font -->

        <!-- Libs and Plugins CSS -->
        <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}"> <!-- Font Icons CSS -->
        <link rel="stylesheet" href="{{ asset('assets/vendor/fancybox/css/fancybox.css') }}"> <!-- Fancybox (lightbox) JS -->
        <link rel="stylesheet" href="{{ asset('assets/vendor/swiper/css/swiper-bundle.min.css') }}"> <!-- Swiper CSS -->

        <!-- Master CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/helper.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">

        <!-- Light style CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/theme-light.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body id="body" class="tt-transition tt-noise tt-magic-cursor tt-smooth-scroll">
        <main id="body-inner">
            <!-- Begin page transition -->
            <div id="tt-page-transition">
                <div class="tt-ptr-overlay-top tt-noise"></div>
                <div class="tt-ptr-overlay-bottom tt-noise"></div>
                <div class="tt-ptr-preloader">
                    <div class="tt-ptr-prel-content">
                        <img src="{{ asset('assets/img/logo-light.png') }}" class="tt-ptr-prel-image" alt="TTM Group Logo">
                    </div>
                </div>
            </div>
            <!-- End page transition -->

            <!-- Begin magic cursor -->
            <div id="magic-cursor">
                <div id="ball"></div>
            </div>
            <!-- End magic cursor -->

            @include('layouts.navigation')

            <!-- Begin content wrap -->
            <div id="tt-content-wrap">
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <div id="tt-page-content">
                    @isset($slot)
                        {{ $slot }}
                    @else
                        @yield('content')
                    @endisset
                </div>

                @include('layouts.footer')
            </div>
            <!-- End content wrap -->
        </main>
        <!-- End body inner -->

        <!-- Scripts -->
        <!-- Core JS -->
        <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script> <!-- jquery JS -->

        <!-- Libs and Plugins JS -->
        <script src="{{ asset('assets/vendor/gsap/gsap.min.js') }}"></script> <!-- GSAP JS -->
        <script src="{{ asset('assets/vendor/gsap/ScrollToPlugin.min.js') }}"></script> <!-- GSAP ScrollToPlugin JS -->
        <script src="{{ asset('assets/vendor/gsap/ScrollTrigger.min.js') }}"></script> <!-- GSAP ScrollTrigger JS -->
        <script src="{{ asset('assets/vendor/lenis.min.js') }}"></script> <!-- Lenis (smooth scroll) JS -->
        <script src="{{ asset('assets/vendor/isotope/imagesloaded.pkgd.min.js') }}"></script> <!-- imagesloaded JS -->
        <script src="{{ asset('assets/vendor/isotope/isotope.pkgd.min.js') }}"></script> <!-- Isotope JS -->
        <script src="{{ asset('assets/vendor/isotope/packery-mode.pkgd.min.js') }}"></script> <!-- Isotope Packery Mode JS -->
        <script src="{{ asset('assets/vendor/fancybox/js/fancybox.umd.js') }}"></script> <!-- Fancybox (lightbox) JS -->
        <script src="{{ asset('assets/vendor/swiper/js/swiper-bundle.min.js') }}"></script> <!-- Swiper JS -->

        <!-- Master JS -->
        <script src="{{ asset('assets/js/theme.js') }}"></script>
    </body>
</html>
