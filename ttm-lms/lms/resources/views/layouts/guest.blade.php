<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="TTM Group - Sign in or register for AI training courses. Premier AI education in South Africa since 2014.">
        <meta name="author" content="TTM Group">
        <link rel="canonical" href="{{ config('app.url') }}{{ request()->getRequestUri() }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <meta property="og:site_name" content="{{ config('app.name') }}">

        <title>@yield('title', config('app.name') . ' - AI Training Excellence')</title>

        <!-- Google fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com/">
        <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@100..900&amp;display=swap" rel="stylesheet">

        <!-- Libs and Plugins CSS -->
        <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/vendor/fancybox/css/fancybox.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/vendor/swiper/css/swiper-bundle.min.css') }}">

        <!-- Master CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/helper.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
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

            <!-- Begin content wrap -->
            <div id="tt-content-wrap">
                <div id="tt-page-content">
                    <div class="tt-auth-card">
                        <div class="tt-auth-card-header">
                            <a href="{{ route('home') }}" class="tt-auth-logo">
                                <img src="{{ asset('assets/img/logo-light.png') }}" class="tt-logo-light" alt="TTM Group">
                                <img src="{{ asset('assets/img/logo-dark.png') }}" class="tt-logo-dark" alt="TTM Group">
                            </a>
                            <h2 class="tt-auth-title">TTM GROUP</h2>
                        </div>
                        <div class="tt-auth-card-body">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- End content wrap -->
        </main>
        <!-- End body inner -->

        <!-- Scripts -->
        <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/gsap/gsap.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/gsap/ScrollToPlugin.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/gsap/ScrollTrigger.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/lenis.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/isotope/imagesloaded.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/isotope/isotope.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/isotope/packery-mode.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/fancybox/js/fancybox.umd.js') }}"></script>
        <script src="{{ asset('assets/vendor/swiper/js/swiper-bundle.min.js') }}"></script>
        <script src="{{ asset('assets/js/theme.js') }}"></script>
    </body>
</html>
