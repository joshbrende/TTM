@extends('layouts.app')

@section('title', 'TTM Group - AI Training Excellence | Leading AI Education in South Africa')

@section('content')

<!-- ========================
///// Begin page header /////
============================= -->
<div id="page-header" class="ph-full ph-full-m ph-center ph-cap-xxxxlg ph-image-parallax ph-caption-parallax">

    <!-- Begin page header image -->
    <div class="ph-image ph-image-cover-2">
        <div class="ph-image-inner">
            <img src="{{ asset('assets/img/bg.png') }}" alt="TTM Group AI Training Background">
        </div>
    </div>
    <!-- End page header image -->
        
    <div class="page-header-inner tt-wrap">

        <div class="ph-caption">
            <div class="ph-caption-inner">
                <h1 class="ph-caption-title">TTM Group<br> AI Training</h1>
                <div class="ph-caption-description max-width-700">
                    Leading AI education in South Africa<br> since 2014
                </div>
            </div>
        </div>

    </div>

    <!-- Begin page header mask -->
    <div class="page-header-inner ph-mask">
        <div class="ph-mask-inner tt-wrap">
            <div class="ph-caption">
                <div class="ph-caption-inner">
                    <h1 class="ph-caption-title">TTM Group</h1>
                    <div class="ph-caption-description max-width-700">
                        Leading AI education in South Africa<br> since 2014
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End page header mask -->

    <!-- Begin social buttons -->
    <div class="ph-social">
        <ul>
            <li><a href="https://www.facebook.com/ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f"></i></a></li>
            <li><a href="https://www.linkedin.com/company/ttm-group" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in"></i></a></li>
            <li><a href="https://www.youtube.com/ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a></li>
            <li><a href="https://x.com/ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter"></i></a></li>
        </ul>
    </div>
    <!-- End social buttons -->

    <!-- Begin scroll down -->
    <div class="tt-scroll-down">
        <a href="#tt-page-content" class="tt-scroll-down-inner tt-magnetic-item" data-offset="0">
            <div class="tt-scrd-icon"></div>
            <svg viewBox="0 0 500 500">
                <defs>
                    <path d="M50,250c0-110.5,89.5-200,200-200s200,89.5,200,200s-89.5,200-200,200S50,360.5,50,250" id="textcircle"></path>
                </defs>
                <text dy="30">
                    <textPath xlink:href="#textcircle">Discover AI Training - Discover AI Training -</textPath>
                </text>
            </svg>
        </a>
    </div>
    <!-- End scroll down -->

</div>
<!-- End page header -->

<!-- Begin page content -->
<div id="tt-page-content">

    <!-- Begin tt-section (About) -->
    <div class="tt-section padding-top-xlg-140 padding-bottom-xlg-120">
        <div class="tt-section-inner tt-wrap">

            <div class="tt-row">
                <div class="tt-col-lg-4">

                    <div class="tt-heading tt-heading-xlg">
                        <h2 class="tt-heading-title tt-text-reveal">About TTM Group</h2>
                    </div>

                    <div class="tt-text-uppercase margin-top-30 tt-text-reveal">
                        AI Training Excellence<br> since 2014
                    </div>

                </div>

                <div class="tt-col-lg-1 padding-top-30">
                </div>

                <div class="tt-col-lg-7 tt-align-self-center">

                    <div class="text-xxlg font-500 tt-text-reveal">
                        TTM Group has evolved from an IT company to South Africa's premier AI training institution, dedicated to empowering professionals across all sectors with cutting-edge artificial intelligence skills.
                    </div>

                    <a href="{{ route('courses.index') }}" class="tt-btn tt-btn-outline margin-top-40 tt-magnetic-item tt-anim-fadeinup">
                        <span data-hover="Explore Courses">Explore Courses</span>
                    </a>
                    
                </div>
            </div>

        </div>
    </div>
    <!-- End tt-section -->

    <!-- Begin tt-section (Featured Courses) -->
    <div class="tt-section padding-top-xlg-140 border-top">
        <div class="tt-section-inner tt-wrap">

            <div class="tt-row">
                <div class="tt-col-xl-8">

                    <div class="tt-heading tt-heading-xxxlg">
                        <h3 class="tt-heading-subtitle tt-text-reveal">Featured Courses</h3>
                        <h2 class="tt-heading-title tt-text-reveal">AI Training Programs</h2>
                    </div>

                    <div class="tt-text-uppercase max-width-400 margin-left-xlg-10-p text-pretty tt-text-reveal">
                        Explore our comprehensive AI training programs designed for South African professionals across all sectors
                    </div>

                </div>
            
                <div class="tt-col-xl-4 tt-align-self-end margin-top-30">

                    <div class="tt-big-round-ptn tt-anim-fadeinup">
                        <a href="{{ route('courses.index') }}" class="tt-big-round-ptn-holder tt-magnetic-item">
                            <div class="tt-big-round-ptn-inner">All<br> Courses</div>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- End tt-section -->

    <!-- Begin tt-section (Scrolling Text) -->
    <div class="tt-section no-padding-top padding-top-xlg-80 padding-bottom-20 padding-bottom-xlg-80">
        <div class="tt-section-inner">

            <div class="tt-scrolling-text-crossed">
                <div class="tt-scrolling-text-crossed-inner">

                    <div class="tt-scrolling-text scrt-dyn-separator scrt-color-reverse" data-scroll-speed="7" data-change-direction="true" data-opposite-direction="true">
                        <div class="tt-scrt-inner">
                            <div class="tt-scrt-content">
                                Leading AI education since 2014 
                                <span class="tt-scrt-separator">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path d="M13.025 1l-2.847 2.828 6.176 6.176h-16.354v3.992h16.354l-6.176 6.176 2.847 2.828 10.975-11z"></path>
                                    </svg>
                                </span> 
                            </div>
                        </div>
                    </div>

                    <div class="tt-scrolling-text scrt-dyn-separator" data-scroll-speed="7" data-change-direction="true">
                        <div class="tt-scrt-inner">
                            <div class="tt-scrt-content">
                                Over 15 years of experience 
                                <span class="tt-scrt-separator">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path d="M13.025 1l-2.847 2.828 6.176 6.176h-16.354v3.992h16.354l-6.176 6.176 2.847 2.828 10.975-11z"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- End tt-section -->

    <!-- Begin tt-section (Services) -->
    <div class="tt-section no-padding-bottom padding-bottom-xlg-80">
        <div class="tt-section-inner tt-wrap">

            <div class="tt-row">
                <div class="tt-col-xl-8">

                    <div class="tt-heading tt-heading-xxxlg">
                        <h3 class="tt-heading-subtitle tt-text-reveal">What We Do</h3>
                        <h2 class="tt-heading-title tt-text-reveal">Services</h2>
                    </div>

                    <div class="tt-text-uppercase max-width-400 margin-left-xlg-10-p text-pretty tt-text-reveal">
                        Comprehensive AI training and consulting services to transform your business and accelerate your career growth.
                    </div>

                </div>
            
                <div class="tt-col-xl-4 tt-align-self-end margin-top-40">

                    <div class="tt-big-arrow tt-ba-angle-bottom-left tt-anim-fadeinup">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M13.025 1l-2.847 2.828 6.176 6.176h-16.354v3.992h16.354l-6.176 6.176 2.847 2.828 10.975-11z"></path>
                        </svg>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- End tt-section -->

    <!-- Begin tt-section (Horizontal Accordion Services) -->
    <div class="tt-section">
        <div class="tt-section-inner">

            <div class="tt-horizontal-accordion tt-hac-alter-hover tt-anim-fadeinup">

                <div class="tt-hac-item cursor-alter">
                    <div class="tt-hac-item-count"></div>
                    <div class="tt-hac-item-inner">
                        <div class="tt-hac-item-content">
                            <div class="tt-haci-content-top">
                                <h2 class="tt-haci-title">AI<br> Courses</h2>
                                <div class="tt-haci-description">
                                    20 specialized AI courses designed for South African professionals across all industries and skill levels. From foundational concepts to advanced implementation strategies.
                                </div>
                            </div>
                            <div class="tt-haci-content-bottom">
                                <a href="{{ route('courses.index') }}" class="tt-btn tt-btn-outline tt-magnetic-item">
                                    <span data-hover="Learn More">Learn More</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tt-hac-item cursor-alter">
                    <div class="tt-hac-item-count"></div>
                    <div class="tt-hac-item-inner">
                        <div class="tt-hac-item-content">
                            <div class="tt-haci-content-top">
                                <h2 class="tt-haci-title">AI<br> Agents</h2>
                                <div class="tt-haci-description">
                                    Transform your business with intelligent AI Agents that Scale, Adapt and Unlock operational efficiency. 24/7 automation for enhanced productivity.
                                </div>
                            </div>
                            <div class="tt-haci-content-bottom">
                                <a href="{{ route('courses.index') }}" class="tt-btn tt-btn-outline tt-magnetic-item">
                                    <span data-hover="Learn More">Learn More</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tt-hac-item cursor-alter">
                    <div class="tt-hac-item-count"></div>
                    <div class="tt-hac-item-inner">
                        <div class="tt-hac-item-content">
                            <div class="tt-haci-content-top">
                                <h2 class="tt-haci-title">Generative<br> AI</h2>
                                <div class="tt-haci-description">
                                    Deliver cutting-edge generative AI strategy for innovative solutions. Content generation, code creation, and ethical AI implementation for modern businesses.
                                </div>
                            </div>
                            <div class="tt-haci-content-bottom">
                                <a href="{{ route('courses.index') }}" class="tt-btn tt-btn-outline tt-magnetic-item">
                                    <span data-hover="Learn More">Learn More</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <!-- End tt-section -->

    <!-- Begin tt-section (Contact CTA) -->
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
        <div class="tt-section-inner tt-wrap">

            <div class="tt-row margin-bottom-40">
                <div class="tt-col-xl-8">

                    <div class="tt-heading tt-heading-xxxlg no-margin">
                        <h3 class="tt-heading-subtitle tt-text-reveal">Contact</h3>
                        <h2 class="tt-heading-title tt-text-reveal">Let's Train<br> Together</h2>
                    </div>

                </div>
            
                <div class="tt-col-xl-4 tt-align-self-end tt-xl-column-reverse margin-top-40">

                    <div class="max-width-600 margin-bottom-10 tt-text-uppercase text-pretty tt-text-reveal">
                        Ready to transform your career with AI? Explore our courses<br> and start your learning journey today!
                    </div>

                    <div class="tt-big-round-ptn margin-top-30 margin-bottom-xlg-80 tt-anim-fadeinup">
                        <a href="{{ route('courses.index') }}" class="tt-big-round-ptn-holder tt-magnetic-item">
                            <div class="tt-big-round-ptn-inner">Get<br> Started!</div>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
    <!-- End tt-section -->

</div>
<!-- End page content -->

@endsection
