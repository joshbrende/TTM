<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Title -->
    <title>@yield('title', 'TTM Group - AI Training Excellence')</title>

    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="description" content="@yield('description', 'TTM Group - Premier AI training institution in Johannesburg, South Africa.')">
    <meta name="author" content="TTM Group">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('../favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('../favicon.ico') }}" type="image/x-icon">

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@100..900&display=swap" rel="stylesheet">

    <!-- Libs and Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('../assets/vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('../assets/vendor/fancybox/css/fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('../assets/vendor/swiper/css/swiper-bundle.min.css') }}">

    <!-- Master CSS -->
    <link rel="stylesheet" href="{{ asset('../assets/css/helper.css') }}">
    <link rel="stylesheet" href="{{ asset('../assets/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('../assets/css/theme-light.css') }}">

    @stack('styles')
</head>

<body id="body" class="tt-transition tt-noise tt-magic-cursor tt-smooth-scroll">
    <main id="body-inner">
        <!-- Begin page transition -->
        <div id="tt-page-transition">
            <div class="tt-ptr-overlay-top tt-noise"></div>
            <div class="tt-ptr-overlay-bottom tt-noise"></div>
            <div class="tt-ptr-preloader">
                <div class="tt-ptr-prel-content">
                    <img src="{{ asset('../assets/img/logo-light.png') }}" class="tt-ptr-prel-image" alt="TTM Group Logo">
                </div>
            </div>
        </div>
        <!-- End page transition -->

        <!-- Begin magic cursor -->
        <div id="magic-cursor">
            <div id="ball"></div>
        </div>
        <!-- End magic cursor -->

        <!-- Begin header -->
        <header id="tt-header" class="tt-header-alter tt-header-scroll tt-header-filled">
            <div class="tt-header-inner tt-noise">
                <div class="tt-header-col tt-header-col-left">
                    <div class="tt-logo">
                        <a href="{{ route('courses.index') }}" class="tt-magnetic-item">
                            <img src="{{ asset('../assets/img/logo-light.png') }}" class="tt-logo-light" alt="TTM Group">
                            <img src="{{ asset('../assets/img/logo-dark.png') }}" class="tt-logo-dark" alt="TTM Group">
                        </a>
                    </div>
                </div>

                <div class="tt-header-col tt-header-col-center">
                    <nav class="tt-main-menu tt-m-menu-center">
                        <div class="tt-main-menu-holder">
                            <div class="tt-main-menu-inner">
                                <ul class="tt-main-menu-list">
                                    <li><a href="{{ route('courses.index') }}">Courses</a></li>
                                    @auth
                                        <li><a href="{{ route('courses.learn', ['course' => 1]) }}">My Courses</a></li>
                                        @if(Auth::user()->hasRole('instructor') || Auth::user()->hasRole('admin'))
                                            <li><a href="{{ route('instructor.courses.index') }}">Instructor</a></li>
                                        @endif
                                        <li>
                                            <a href="#">{{ Auth::user()->name }}</a>
                                            <ul class="tt-submenu">
                                                <li><a href="{{ route('profile.edit') }}">Profile</a></li>
                                                <li>
                                                    <form method="POST" action="{{ route('logout') }}">
                                                        @csrf
                                                        <button type="submit" style="background:none;border:none;color:inherit;cursor:pointer;width:100%;text-align:left;padding:10px;">Logout</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </li>
                                    @else
                                        <li><a href="{{ route('login') }}">Login</a></li>
                                        <li><a href="{{ route('register') }}">Register</a></li>
                                    @endauth
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </header>
        <!-- End header -->

        <!-- Begin main content -->
        @yield('content')
        <!-- End main content -->

        <!-- Begin footer -->
        <footer id="tt-footer" class="tt-footer">
            <div class="tt-footer-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <p>&copy; {{ date('Y') }} TTM Group. All rights reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End footer -->
    </main>

    <!-- Scripts -->
    <script src="{{ asset('../assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/gsap/gsap.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/gsap/ScrollToPlugin.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/gsap/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/lenis.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/isotope/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/isotope/packery-mode.pkgd.min.js') }}"></script>
    <script src="{{ asset('../assets/vendor/fancybox/js/fancybox.umd.js') }}"></script>
    <script src="{{ asset('../assets/vendor/swiper/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('../assets/js/theme.js') }}"></script>

    @stack('scripts')
</body>
</html>
