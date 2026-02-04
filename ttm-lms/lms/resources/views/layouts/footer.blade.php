<footer id="tt-footer" class="border-top">
    <div class="tt-footer-inner tt-wrap">

        <div class="tt-row">
            <div class="tt-col-xl-3 tt-col-sm-6">
                <div class="tt-footer-widget">
                    <h5 class="tt-footer-widget-heading">Quick Links</h5>
                    <ul class="tt-footer-widget-list">
                        <li><a href="{{ route('courses.index') }}" class="tt-link">All Courses</a></li>
                        <li><a href="{{ route('home') }}" class="tt-link">Home</a></li>
                        @auth
                            <li><a href="{{ route('dashboard') }}" class="tt-link">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="tt-link">Login</a></li>
                            <li><a href="{{ route('register') }}" class="tt-link">Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <div class="tt-col-xl-3 tt-col-sm-6">
                <div class="tt-footer-widget">
                    <h5 class="tt-footer-widget-heading">Course Categories</h5>
                    <ul class="tt-footer-widget-list">
                        <li><a href="{{ route('courses.index') }}" class="tt-link">Business & Management</a></li>
                        <li><a href="{{ route('courses.index') }}" class="tt-link">Industry-Specific</a></li>
                        <li><a href="{{ route('courses.index') }}" class="tt-link">Technical & Infrastructure</a></li>
                    </ul>
                </div>
            </div>

            <div class="tt-col-xl-3 tt-col-sm-6">
                <div class="tt-footer-widget">
                    <h5 class="tt-footer-widget-heading">Contact</h5>
                    <ul class="tt-footer-widget-list">
                        <li>
                            <a href="https://www.google.com/maps/place/Fourways,+Johannesburg,+South+Africa" class="tt-link" target="_blank" rel="nofollow noopener">30 Dias Crescent<br> Fourways, Johannesburg 2055<br> South Africa</a>
                        </li>
                        <li><a href="mailto:events@ttm-group.co.za" class="tt-link">events@ttm-group.co.za</a></li>
                        <li><a href="tel:+27662431698" class="tt-link">+27 66 243 1698</a></li>
                        <li>
                            <div class="tt-social-buttons">
                                <ul>
                                    <li><a href="https://www.facebook.com/ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="https://www.linkedin.com/company/ttm-group" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                    <li><a href="https://www.youtube.com/ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a></li>
                                    <li><a href="https://x.com/ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a></li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="tt-col-xl-3 tt-col-sm-6 tt-justify-content-xl-end">
                <div class="tt-footer-widget">
                    <ul class="tt-footer-widget-list">
                        <li>
                            <div class="tt-footer-logo"> 
                                <a href="{{ config('app.main_site_url', 'https://www.ttm-group.co.za') }}" class="tt-magnetic-item" target="_blank" rel="noopener">
                                    <img src="{{ asset('assets/img/logo-light.png') }}" class="tt-logo-light" loading="lazy" alt="{{ config('app.name') }}">
                                    <img src="{{ asset('assets/img/logo-dark.png') }}" class="tt-logo-dark" loading="lazy" alt="{{ config('app.name') }}">
                                </a>
                            </div>
                        </li>
                        <li>
                            <div class="tt-footer-copyright">
                                © <span class="tt-copyright-year"></span> <a href="{{ config('app.main_site_url', 'https://www.ttm-group.co.za') }}/" class="tt-link" target="_blank" rel="nofollow noopener">{{ config('app.name') }}</a><br> 
                                AI Training & Consulting Specialists<br>
                                All Rights Reserved
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</footer>
<!-- End tt-footer -->
