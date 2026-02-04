<!-- ===================
///// Begin header /////
========================
* Use class "tt-header-scroll" to hide header on scroll down and show on scroll up.
* Use class "tt-header-fixed" to set header to fixed position (no effect with class "tt-header-scroll").
* Use class "tt-header-filled" to add background color to header on scroll (effect only with class "tt-header-scroll" and "tt-header-fixed").
* Use class "tt-header-alter" to enable alternative layout (for desktop only!).
-->
<header id="tt-header" class="tt-header-alter tt-header-scroll tt-header-filled">
    <div class="tt-header-inner tt-noise"> 

        <div class="tt-header-col tt-header-col-left">

            <!-- Begin logo -->
            <div class="tt-logo"> 
                <a href="{{ route('home') }}" class="tt-magnetic-item">
                    <img src="{{ asset('assets/img/logo-light.png') }}" class="tt-logo-light" alt="TTM Group">
                    <img src="{{ asset('assets/img/logo-dark.png') }}" class="tt-logo-dark" alt="TTM Group">
                </a>
            </div>
            <!-- End logo -->

        </div> <!-- /.tt-header-col -->

        <div class="tt-header-col tt-header-col-center">

            <!-- Begin main menu (classic) -->
            <nav class="tt-main-menu tt-m-menu-center">
                <div class="tt-main-menu-holder">
                    <div class="tt-main-menu-inner">
                        <div class="tt-main-menu-content">

                            <!-- Begin main menu list -->
                            <ul class="tt-main-menu-list">

                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ config('app.main_site_url', 'https://www.ttm-group.co.za') }}" target="_blank" rel="noopener">Main Site</a></li>

                                <!-- Begin submenu (submenu master) -->
                                <li class="tt-submenu-wrap tt-submenu-master">
                                    <div class="tt-submenu-trigger">
                                        <a href="#">Courses</a>
                                    </div>
                                    <div class="tt-submenu">
                                        <ul class="tt-submenu-list">
                                            <li><a href="{{ route('courses.index') }}">All Courses</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <!-- End submenu (sub-master) -->

                                @auth
                                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                @if(Auth::user()->hasRole('instructor') || Auth::user()->hasRole('admin'))
                                <li class="{{ request()->routeIs('instructor.*') ? 'active' : '' }}"><a href="{{ route('instructor.courses.index') }}">Instructor</a></li>
                                @endif
                                @if(Auth::user()->hasRole('admin'))
                                <li class="{{ request()->routeIs('admin.*') ? 'active' : '' }}"><a href="{{ route('admin.index') }}">Admin</a></li>
                                @endif
                                @endauth

                            </ul>
                            <!-- End main menu list -->

                        </div> <!-- /.tt-main-menu-content -->
                    </div> <!-- /.tt-main-menu-inner -->
                </div> <!-- /.tt-main-menu-holder -->

            </nav> 
            <!-- End main menu -->

        </div> <!-- /.tt-header-col -->

        <div class="tt-header-col tt-header-col-right">

            <!-- Begin mobile menu toggle button (for "tt-main-menu") --> 
            <div id="tt-m-menu-toggle-btn-wrap">
                <div class="tt-m-menu-toggle-btn-text">
                    <span class="tt-m-menu-text-menu">Menu</span>
                    <span class="tt-m-menu-text-close">Close</span>
                </div>
                <div class="tt-m-menu-toggle-btn-holder">
                    <a href="#" class="tt-m-menu-toggle-btn"><span></span></a>
                </div>
            </div>
            <!-- End mobile menu toggle button -->

            @auth
            <!-- Begin user dropdown -->
            <div class="tt-header-user-dropdown hide-from-xlg">
                <div class="tt-user-dropdown">
                    <div class="tt-user-dropdown-trigger tt-magnetic-item">
                        <span>{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="tt-user-dropdown-menu">
                        <a href="{{ route('profile.edit') }}" class="tt-user-dropdown-item">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="tt-user-dropdown-item" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">Log Out</button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End user dropdown -->
            @else
            <!-- Begin header button (hidden on small screens!) -->
            <a href="{{ route('login') }}" class="tt-btn tt-btn-secondary hide-from-xlg tt-magnetic-item">
                <span data-hover="Login">Login</span>
            </a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="tt-btn tt-btn-outline hide-from-xlg tt-magnetic-item" style="margin-left: 10px;">
                <span data-hover="Register">Register</span>
            </a>
            @endif
            <!-- End header button -->
            @endauth

            <!-- Begin style switch button -->
            <div class="tt-style-switch">
                <div class="tt-style-switch-inner tt-magnetic-item">
                    <div class="tt-stsw-light">
                        <i class="fas fa-sun"></i>
                    </div>
                    <div class="tt-stsw-dark">
                        <i class="fas fa-moon"></i>
                    </div>
                </div>
            </div>
            <!-- End style switch button -->

        </div> <!-- /.header-col -->
    </div> <!-- /.header-inner -->
</header>
<!-- End header -->
