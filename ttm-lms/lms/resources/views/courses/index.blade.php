@extends('layouts.app')

@section('title', 'AI Training Courses | TTM Group - Leading AI Education in South Africa')

@section('content')

<!-- ========================
///// Begin page header /////
============================= -->
<div id="page-header" class="ph-full ph-full-m ph-cap-xxxxlg ph-center ph-image-parallax ph-caption-parallax">
    
    <div class="page-header-inner tt-wrap">
        <div class="ph-caption">
            <div class="ph-caption-inner">
                <h2 class="ph-caption-subtitle">Our AI Training</h2>
                <h1 class="ph-caption-title">Courses</h1>
                <div class="ph-caption-description max-width-700">
                    Transform your career with cutting-edge AI education in Johannesburg, South Africa.
                </div>
            </div>
        </div>
    </div>

    <!-- Begin page header mask -->
    <div class="page-header-inner ph-mask">
        <div class="ph-mask-inner tt-wrap">
            <div class="ph-caption">
                <div class="ph-caption-inner">
                    <h2 class="ph-caption-subtitle">Our AI Training</h2>
                    <h1 class="ph-caption-title">Courses</h1>
                    <div class="ph-caption-description max-width-700">
                        Transform your career with cutting-edge AI education in Johannesburg, South Africa.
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
            <li><a href="https://www.youtube.com/@ttmgroup" class="tt-magnetic-item" target="_blank" rel="noopener"><i class="fa-brands fa-youtube"></i></a></li>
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

    <!-- =======================
    ///// Begin tt-section /////
    ============================ -->
    <div class="tt-section">
        <div class="tt-section-inner max-width-2200">

            <!-- Begin portfolio grid -->
            <div id="portfolio-grid" class="pgi-hover">

                <!-- Begin tt-Grid -->
                <div class="tt-grid ttgr-layout-4 ttgr-gap-3">

                    <!-- Begin tt-Ggrid top content -->
                    <div class="tt-grid-top">

                        <!-- Begin tt-Ggrid categories/filter classic -->
                        <div class="tt-grid-categories-classic">
                            <div class="ttgr-cat-classic-nav ttgr-cat-classic-center">
                                <ul class="ttgr-cat-classic-list">
                                    <li class="ttgr-cat-classic-item">
                                        <a href="#portfolio-grid" data-offset="80" class="active" data-filter="*">All</a>
                                    </li>
                                    @foreach($categories ?? [] as $category)
                                        <li class="ttgr-cat-classic-item">
                                            <a href="#portfolio-grid" data-offset="80" data-filter=".category-{{ $category->slug }}">{{ $category->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <!-- End tt-Ggrid categories/filter classic -->

                    </div>
                    <!-- End tt-Grid top content -->

                    <!-- Begin tt-Grid items wrap -->
                    <div class="tt-grid-items-wrap isotope-items-wrap">

                        @forelse($courses as $course)
                            <div class="tt-grid-item isotope-item @foreach($course->categories as $cat)category-{{ $cat->slug }} @endforeach">
                                <div class="ttgr-item-inner">
                                    <div class="portfolio-grid-item">
                                        <a href="{{ route('courses.show', $course->slug) }}" class="pgi-image-wrap" data-cursor="View<br>Course">
                                            <div class="pgi-image-holder">
                                                <div class="pgi-image-inner tt-anim-zoomin">
                                                    <figure class="pgi-image ttgr-height">
                                                        @if($course->featured_image)
                                                            <img src="{{ asset('storage/' . $course->featured_image) }}" loading="lazy" alt="{{ $course->title }}">
                                                        @else
                                                            <img src="{{ asset('assets/img/portfolio/800/finance.jpg') }}" loading="lazy" alt="{{ $course->title }}">
                                                        @endif
                                                    </figure>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="pgi-caption">
                                            <div class="pgi-caption-inner">
                                                <h2 class="pgi-title">
                                                    <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                                                </h2>
                                                <div class="pgi-categories-wrap">
                                                    @foreach($course->categories->take(1) as $category)
                                                        <div class="pgi-category">{{ $category->name }}</div>
                                                    @endforeach
                                                    @if($course->categories->isEmpty())
                                                        <div class="pgi-category">General</div>
                                                    @endif
                                                </div>
                                                <!-- Star Rating -->
                                                @if($course->rating > 0)
                                                    <div class="star-rating margin-top-15">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= floor($course->rating))
                                                                <i class="fas fa-star"></i>
                                                            @elseif($i - 0.5 <= $course->rating)
                                                                <i class="fas fa-star-half-alt"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <span class="rating-text">{{ number_format($course->rating, 1) }}</span>
                                                    </div>
                                                @else
                                                    <div class="star-rating margin-top-15">
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <span class="rating-text">New</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="tt-col-12">
                                <div class="tt-empty-state tt-anim-fadeinup">
                                    <div class="tt-empty-state-icon">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                    <h3 class="tt-empty-state-title">No Courses Available</h3>
                                    <p class="tt-empty-state-text">Check back soon for new courses!</p>
                                </div>
                            </div>
                        @endforelse

                    </div>
                    <!-- End tt-Grid items wrap -->

                </div>
                <!-- End tt-Grid -->

            </div>
            <!-- End portfolio grid -->

            <!-- Pagination -->
            @if($courses->hasPages())
                <div class="tt-pagination tt-pagin-center tt-anim-fadeinup margin-top-60">
                    <div class="tt-pagin-prev">
                        @if($courses->onFirstPage())
                            <span class="tt-pagin-item disabled"><i class="fas fa-arrow-left"></i></span>
                        @else
                            <a href="{{ $courses->previousPageUrl() }}" class="tt-pagin-item tt-magnetic-item"><i class="fas fa-arrow-left"></i></a>
                        @endif
                    </div>
                    <div class="tt-pagin-numbers">
                        @foreach($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)
                            <a href="{{ $url }}" class="tt-pagin-item tt-magnetic-item {{ $courses->currentPage() == $page ? 'active' : '' }}">{{ $page }}</a>
                        @endforeach
                    </div>
                    <div class="tt-pagin-next">
                        @if($courses->hasMorePages())
                            <a href="{{ $courses->nextPageUrl() }}" class="tt-pagin-item tt-magnetic-item"><i class="fas fa-arrow-right"></i></a>
                        @else
                            <span class="tt-pagin-item disabled"><i class="fas fa-arrow-right"></i></span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>
    <!-- End tt-section -->

    <!-- =======================
    ///// Begin tt-section (Contact CTA) /////
    ============================ -->
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120 border-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row margin-bottom-40">
                <div class="tt-col-xl-8">
                    <div class="tt-heading tt-heading-xxxlg no-margin">
                        <h3 class="tt-heading-subtitle tt-text-reveal">Contact</h3>
                        <h2 class="tt-heading-title tt-text-reveal">Let's Train<br> Together</h2>
                    </div>
                </div>
                <div class="tt-col-xl-4 tt-align-self-end tt-xl-column-reverse margin-top-40">
                    <div class="max-width-600 margin-bottom-10 tt-text-uppercase tt-text-reveal">
                        Feeling good about a new project? Write me what's in your mind<br> and let's talk about it!
                    </div>
                    <div class="tt-big-round-ptn margin-top-30 margin-bottom-xlg-80 tt-anim-fadeinup">
                        <a href="{{ route('home') }}#contact" class="tt-big-round-ptn-holder tt-magnetic-item">
                            <div class="tt-big-round-ptn-inner">Let's<br> Connect!</div>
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
