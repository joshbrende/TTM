@extends('layouts.app')

@section('title', $course->title . ' | TTM Group - 3-Day Intensive Short Course')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/curriculum.css') }}">
<style>
    #tt-page-content h1,
    #tt-page-content h2,
    #tt-page-content h3,
    #tt-page-content h4,
    #tt-page-content h5,
    #tt-page-content h6,
    #tt-page-content .tt-heading-title,
    #tt-page-content .ph-caption-title {
        color: #000000 !important;
    }

    #tt-page-content .benefit-item,
    #tt-page-content .benefit-item h4,
    #tt-page-content .benefit-item p,
    #tt-page-content .benefits-heading,
    #tt-page-content .curriculum-heading,
    #tt-page-content .overview-heading,
    #tt-page-content .section-heading {
        color: #ffffff !important;
    }
    
    /* Ensure curriculum titles are visible */
    .tt-curriculum-day-title,
    .tt-curriculum-module-title,
    .tt-curriculum-sidebar-title {
        color: var(--tt-text-color, #efedea) !important;
    }
    
    /* Ensure module content fits properly */
    .tt-curriculum-module-item {
        min-height: auto !important;
        height: auto !important;
        overflow: visible !important;
    }
    
    .tt-curriculum-module-description {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        white-space: normal !important;
        max-height: none !important;
    }
</style>
@endpush

@section('content')

<!-- ========================
///// Begin page header /////
============================= -->
<div id="page-header" class="ph-full ph-full-m ph-cap-xlg ph-center ph-image-parallax ph-caption-parallax">

    <!-- Begin page header image -->
    <div class="ph-image ph-image-cover-4">
        <div class="ph-image-inner">
            @if($course->featured_image)
                <img src="{{ asset('storage/' . $course->featured_image) }}" loading="lazy" alt="{{ $course->title }}">
            @else
                <img src="{{ asset('assets/img/portfolio/800/finance.jpg') }}" loading="lazy" alt="{{ $course->title }}">
            @endif
        </div>
    </div>
    <!-- End page header image -->
        
    <div class="page-header-inner tt-wrap">
        <div class="ph-caption">
            <div class="ph-caption-inner">
                <h1 class="ph-caption-title">{{ $course->title }}</h1>
                <div class="ph-caption-categories">
                    @if($course->duration)
                        <div class="ph-caption-category">{{ $course->duration }}-Day Course</div>
                    @endif
                    @foreach($course->categories->take(1) as $category)
                        <div class="ph-caption-category">{{ $category->name }}</div>
                    @endforeach
                </div>
                <!-- Star Rating -->
                @if($course->rating > 0)
                    <div class="ph-caption-rating margin-top-20">
                        <div class="star-rating">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($course->rating))
                                    <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= $course->rating)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <div class="rating-text">{{ number_format($course->rating, 1) }}/5.0 - Excellent Course</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Begin page header share -->
    <div class="ph-share">
        <div class="ph-share-inner">
            <div class="ph-share-trigger">
                <div class="ph-share-text">Share</div>
                <div class="ph-share-icon"><i class="fas fa-share"></i></div>
            </div>
            <div class="ph-share-buttons">
                <ul>
                    <li><a href="#" class="tt-magnetic-item" title="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="#" class="tt-magnetic-item" title="Share on X"><i class="fa-brands fa-x-twitter"></i></a></li>
                    <li><a href="#" class="tt-magnetic-item" title="Share on Pinterest"><i class="fa-brands fa-pinterest"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End page header share -->

    <!-- Begin scroll down -->
    <div class="tt-scroll-down">
        <a href="#tt-page-content" class="tt-scroll-down-inner tt-magnetic-item" data-offset="0">
            <div class="tt-scrd-icon"></div>
            <svg viewBox="0 0 500 500">
                <defs>
                    <path d="M50,250c0-110.5,89.5-200,200-200s200,89.5,200,200s-89.5,200-200,200S50,360.5,50,250" id="textcircle"></path>
                </defs>
                <text dy="30">
                    <textPath xlink:href="#textcircle">Scroll to Explore - Scroll to Explore -</textPath>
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
    ///// Begin tt-section (About) /////
    ============================ -->
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
        <div class="tt-section-inner tt-wrap">

            <div class="tt-row">
                <div class="tt-col-lg-4 padding-right-md-5-p">
                    <div class="tt-heading tt-heading-xlg margin-bottom-30">
                        <h2 class="tt-heading-title tt-text-reveal">About the<br> Course</h2>
                    </div>
                </div>

                <div class="tt-col-lg-8">
                    <div class="tt-anim-fadeinup">
                        <p>{{ $course->description }}</p>
                    </div>

                    <!-- Begin project info list -->
                    <div class="tt-project-info-list tt-pil-inline tt-anim-fadeinup margin-top-40">
                        <ul>
                            @if($course->duration)
                                <li>
                                    <div class="pi-list-heading">Course Duration</div>
                                    <div class="pi-list-cont">{{ $course->duration }} Days</div>
                                </li>
                            @endif
                            <li>
                                <div class="pi-list-heading">Enhances</div>
                                <div class="pi-list-cont">SAQA Qualifications</div>
                            </li>
                            <li>
                                <div class="pi-list-heading">Certification</div>
                                <div class="pi-list-cont">Professional Development</div>
                            </li>
                            @if($course->isFree())
                                <li>
                                    <div class="pi-list-heading">Price</div>
                                    <div class="pi-list-cont">Free</div>
                                </li>
                            @else
                                <li>
                                    <div class="pi-list-heading">Price</div>
                                    <div class="pi-list-cont">R{{ number_format($course->price, 2) }}</div>
                                </li>
                            @endif
                            @if($course->instructor)
                                <li>
                                    <div class="pi-list-heading">Instructor</div>
                                    <div class="pi-list-cont">{{ $course->instructor->full_name }}</div>
                                </li>
                            @endif
                        </ul>
                    </div>
                    <!-- End project info list -->

                </div>
            </div>

        </div>
    </div>
    <!-- End tt-section -->

    <!-- =======================
    ///// Begin tt-section (Course Instructions) /////
    ============================ -->
    @if($course->instructions)
    <div class="tt-section no-padding-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <div class="tt-box tt-box-border tt-box-large">
                            <h3 class="margin-bottom-20 overview-heading">
                                <i class="fas fa-info-circle"></i> Course Instructions
                            </h3>
                            <div class="text-lg" style="color: var(--tt-text-color, #efedea); line-height: 1.8;">
                                {!! nl2br(e($course->instructions)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->
    @endif

    <!-- =======================
    ///// Begin tt-section (Learning Guidelines) /////
    ============================ -->
    @if($course->learning_guidelines)
    <div class="tt-section no-padding-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <div class="tt-box tt-box-border tt-box-large">
                            <h3 class="margin-bottom-20 overview-heading">
                                <i class="fas fa-book-reader"></i> Learning Guidelines
                            </h3>
                            <div class="text-lg" style="color: var(--tt-text-color, #efedea); line-height: 1.8;">
                                {!! nl2br(e($course->learning_guidelines)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->
    @endif

    <!-- =======================
    ///// Begin tt-section (Learning Map) /////
    ============================ -->
    @if($course->learningMaps->count() > 0)
    <div class="tt-section no-padding-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <div class="tt-box tt-box-border tt-box-large">
                            <h3 class="margin-bottom-30 overview-heading">
                                <i class="fas fa-map"></i> Learning Map
                            </h3>
                            <div class="tt-learning-map">
                                @foreach($course->learningMaps as $index => $map)
                                    <div class="tt-learning-map-item" style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));">
                                        <div style="display: flex; gap: 20px; align-items: start;">
                                            <div class="tt-learning-map-icon" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; background: var(--tt-main-color, #bf4a1a); border-radius: 50%; font-size: 24px; color: #fff; flex-shrink: 0;">
                                                @if($map->icon)
                                                    <i class="{{ $map->icon }}"></i>
                                                @else
                                                    <span style="font-weight: 700;">{{ $index + 1 }}</span>
                                                @endif
                                            </div>
                                            <div style="flex: 1;">
                                                <h4 class="section-heading" style="margin-bottom: 10px;">{{ $map->title }}</h4>
                                                @if($map->description)
                                                    <p style="color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 15px;">{{ $map->description }}</p>
                                                @endif
                                                
                                                @if($map->learning_objectives && count($map->learning_objectives) > 0)
                                                    <div style="margin-bottom: 15px;">
                                                        <strong style="color: var(--tt-text-color, #efedea);">Learning Objectives:</strong>
                                                        <ul class="tt-list" style="margin-top: 10px;">
                                                            @foreach($map->learning_objectives as $objective)
                                                                <li style="color: var(--tt-text-muted-color, #8f8f8f);">{{ $objective }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif

                                                @if($map->outcomes && count($map->outcomes) > 0)
                                                    <div>
                                                        <strong style="color: var(--tt-text-color, #efedea);">Expected Outcomes:</strong>
                                                        <ul class="tt-list" style="margin-top: 10px;">
                                                            @foreach($map->outcomes as $outcome)
                                                                <li style="color: var(--tt-text-muted-color, #8f8f8f);">{{ $outcome }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif

                                                @if($map->estimated_time)
                                                    <div style="margin-top: 10px; font-size: 12px; color: var(--tt-main-color, #bf4a1a);">
                                                        <i class="fas fa-clock"></i> Estimated Time: {{ $map->estimated_time }} minutes
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->
    @endif

    <!-- =======================
    ///// Begin tt-section (Assessment Guide) /////
    ============================ -->
    @if($course->assessment_guide)
    <div class="tt-section no-padding-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <div class="tt-box tt-box-border tt-box-large">
                            <h3 class="margin-bottom-20 overview-heading">
                                <i class="fas fa-clipboard-check"></i> Assessment Guide
                            </h3>
                            <div class="text-lg" style="color: var(--tt-text-color, #efedea); line-height: 1.8;">
                                {!! nl2br(e($course->assessment_guide)) !!}
                            </div>
                            
                            @php
                                $formativeQuizzes = $course->quizzes->where('assessment_type', 'formative');
                                $summativeQuizzes = $course->quizzes->where('assessment_type', 'summative');
                                $formativeAssignments = $course->assignments->where('assessment_type', 'formative');
                                $summativeAssignments = $course->assignments->where('assessment_type', 'summative');
                            @endphp

                            <div class="tt-row margin-top-40">
                                <div class="tt-col-md-6">
                                    <div class="tt-assessment-type-box" style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                                        <h4 style="color: #22c55e; margin-bottom: 15px;">
                                            <i class="fas fa-chart-line"></i> Formative Assessments
                                        </h4>
                                        <p style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 14px; margin-bottom: 15px;">
                                            Ongoing assessments to monitor learning progress and provide feedback.
                                        </p>
                                        <ul class="tt-list" style="color: var(--tt-text-color, #efedea);">
                                            @if($formativeQuizzes->count() > 0)
                                                <li>{{ $formativeQuizzes->count() }} Formative Quiz{{ $formativeQuizzes->count() > 1 ? 'zes' : '' }}</li>
                                            @endif
                                            @if($formativeAssignments->count() > 0)
                                                <li>{{ $formativeAssignments->count() }} Formative Assignment{{ $formativeAssignments->count() > 1 ? 's' : '' }}</li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                                <div class="tt-col-md-6">
                                    <div class="tt-assessment-type-box" style="background: rgba(191, 74, 26, 0.1); border: 1px solid rgba(191, 74, 26, 0.3); border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                                        <h4 style="color: var(--tt-main-color, #bf4a1a); margin-bottom: 15px;">
                                            <i class="fas fa-trophy"></i> Summative Assessments
                                        </h4>
                                        <p style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 14px; margin-bottom: 15px;">
                                            Final assessments to evaluate overall learning and course completion.
                                        </p>
                                        <ul class="tt-list" style="color: var(--tt-text-color, #efedea);">
                                            @if($summativeQuizzes->count() > 0)
                                                <li>{{ $summativeQuizzes->count() }} Summative Quiz{{ $summativeQuizzes->count() > 1 ? 'zes' : '' }}</li>
                                            @endif
                                            @if($summativeAssignments->count() > 0)
                                                <li>{{ $summativeAssignments->count() }} Summative Assignment{{ $summativeAssignments->count() > 1 ? 's' : '' }}</li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->
    @endif

    <!-- =======================
    ///// Begin tt-section (Course Overview) /////
    ============================ -->
    <div class="tt-section no-padding-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <div class="tt-box tt-box-border tt-box-large">
                            <h3 class="margin-bottom-20 overview-heading">Course Overview</h3>
                            <p class="text-lg">{{ $course->short_description ?? $course->description }}</p>
                            
                            <div class="tt-row margin-top-30">
                                <div class="tt-col-md-6">
                                    <h4 class="margin-bottom-15 section-heading">What You'll Learn</h4>
                                    <ul class="tt-list tt-list-arrow">
                                        <li><strong>AI Fundamentals:</strong> Core AI concepts and their application in municipal governance</li>
                                        <li><strong>Performance Frameworks:</strong> Design AI-enabled systems aligned with SALGA's strategic outcomes</li>
                                        <li><strong>Intelligent Oversight:</strong> Deploy AI-powered early warning systems and predictive analytics</li>
                                        <li><strong>Data Analytics:</strong> Transform municipal data into actionable intelligence for decision-making</li>
                                        <li><strong>Problem Solving:</strong> Address critical challenges like debt collection, infrastructure, and compliance</li>
                                        <li><strong>Organizational Capability:</strong> Build AI literacy and create sustainable implementation roadmaps</li>
                                    </ul>
                                </div>
                                <div class="tt-col-md-6">
                                    <h4 class="margin-bottom-15 section-heading">Course Structure</h4>
                                    <ul class="tt-list tt-list-arrow">
                                        <li>{{ $course->units->count() }} Learning Units across {{ $course->duration ?? 3 }} days</li>
                                        @if($course->quizzes->count() > 0)
                                            <li>{{ $course->quizzes->count() }} Quizzes</li>
                                        @endif
                                        @if($course->assignments->count() > 0)
                                            <li>{{ $course->assignments->count() }} Assignments</li>
                                        @endif
                                        <li>Professional Certification</li>
                                        <li>Lifetime Access</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->

    <!-- =======================
    ///// Begin tt-section (Enrollment) /////
    ============================ -->
    <div class="tt-section">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-9">
                    <div class="text-xxlg tt-text-reveal">
                        {{ $course->short_description ?? 'Transform your career with cutting-edge AI applications.' }}
                    </div>
                </div>
                <div class="tt-col-lg-3">
                    @if($isEnrolled)
                        <div class="tt-anim-fadeinup margin-top-40">
                            <div class="tt-box tt-box-border">
                                <p class="margin-bottom-20"><i class="fas fa-check-circle"></i> You are enrolled</p>
                                <p class="margin-bottom-20">Progress: {{ $enrollment->progress_percentage }}%</p>
                                <a href="{{ route('courses.learn', $course->slug) }}" class="tt-btn tt-btn-primary tt-btn-full tt-magnetic-item">
                                    <span data-hover="Continue Learning">Continue Learning</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="tt-anim-fadeinup margin-top-40">
                            <div class="tt-box tt-box-border">
                                @if($course->isFree())
                                    <h3 class="margin-bottom-20">Free Course</h3>
                                    <a href="{{ route('courses.verify', $course) }}" class="tt-btn tt-btn-primary tt-btn-full tt-magnetic-item">
                                        <span data-hover="Start Course">Start Course</span>
                                    </a>
                                @else
                                    <h3 class="margin-bottom-20">R{{ number_format($course->price, 2) }}</h3>
                                    <a href="{{ route('courses.verify', $course) }}" class="tt-btn tt-btn-primary tt-btn-full tt-magnetic-item">
                                        <span data-hover="Start Course">Start Course</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->

    <!-- =======================
    ///// Begin tt-section (Curriculum) /////
    ============================ -->
    @if($course->units->count() > 0)
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-heading tt-heading-xxxlg margin-bottom-60">
                <h2 class="tt-heading-title tt-text-reveal curriculum-heading">Course Curriculum</h2>
                <div class="tt-heading-subtitle tt-text-reveal">
                    @if($course->duration)
                        {{ $course->duration }}-Day Intensive Professional Development
                    @else
                        Professional Development Course
                    @endif
                </div>
            </div>

            @php
                // Group units by day based on order and title patterns
                $dayGroups = [];
                
                // Define day boundaries based on typical 3-day course structure
                // Day 1: orders 1-5, Day 2: orders 6-9, Day 3: orders 10+
                $dayBoundaries = [
                    1 => ['start' => 1, 'end' => 5],
                    2 => ['start' => 6, 'end' => 9],
                    3 => ['start' => 10, 'end' => 999]
                ];
                
                foreach($course->units->sortBy('order') as $unit) {
                    $unitDay = 1;
                    $titleLower = strtolower($unit->title);
                    
                    // First try to detect from title
                    if (preg_match('/day\s*1/i', $titleLower) || preg_match('/^day\s*1:/i', $titleLower)) {
                        $unitDay = 1;
                    } elseif (preg_match('/day\s*2/i', $titleLower) || preg_match('/^day\s*2:/i', $titleLower)) {
                        $unitDay = 2;
                    } elseif (preg_match('/day\s*3/i', $titleLower) || preg_match('/^day\s*3:/i', $titleLower)) {
                        $unitDay = 3;
                    } else {
                        // Fallback: determine by order
                        if ($unit->order <= 5) {
                            $unitDay = 1;
                        } elseif ($unit->order <= 9) {
                            $unitDay = 2;
                        } else {
                            $unitDay = 3;
                        }
                    }
                    
                    if (!isset($dayGroups[$unitDay])) {
                        $dayGroups[$unitDay] = [];
                    }
                    $dayGroups[$unitDay][] = $unit;
                }
                
                // Sort days
                ksort($dayGroups);
                
                // Extract time slot from content if available
                function extractTimeSlot($content) {
                    if (preg_match('/\*\*Time Slot:\*\*\s*([^\n]+)/', $content, $matches)) {
                        return trim($matches[1]);
                    }
                    return null;
                }
            @endphp

            <div class="tt-row">
                <!-- Main Curriculum Content -->
                <div class="tt-col-lg-8">
                    
                    @foreach($dayGroups as $day => $units)
                        <div class="tt-curriculum-day tt-anim-fadeinup margin-bottom-60">
                            <!-- Day Header -->
                            <div class="tt-curriculum-day-header">
                                <div class="tt-curriculum-day-number">Day {{ $day }}</div>
                                <h3 class="tt-curriculum-day-title curriculum-heading">
                                    @if($day == 1)
                                        Foundations of AI-Enabled Performance Management
                                    @elseif($day == 2)
                                        Implementing AI-Powered Monitoring Systems
                                    @elseif($day == 3)
                                        Advanced Applications and Implementation
                                    @else
                                        Day {{ $day }} Content
                                    @endif
                                </h3>
                            </div>

                            <!-- Day Modules -->
                            <div class="tt-curriculum-modules">
                                @foreach($units as $index => $unit)
                                    @php
                                        $timeSlot = extractTimeSlot($unit->content);
                                        $isModule = preg_match('/Module\s+\d+:/i', $unit->title);
                                        $moduleNumber = $isModule ? preg_replace('/.*Module\s+(\d+):.*/i', '$1', $unit->title) : null;
                                    @endphp
                                    
                                    <div class="tt-curriculum-module-item cursor-alter">
                                        <div class="tt-curriculum-module-header">
                                            <div class="tt-curriculum-module-number">
                                                @if($moduleNumber)
                                                    {{ $moduleNumber }}
                                                @else
                                                    {{ $index + 1 }}
                                                @endif
                                            </div>
                                            <div class="tt-curriculum-module-content">
                                                <h4 class="tt-curriculum-module-title" style="color: var(--tt-text-color, #efedea) !important;">{{ $unit->title }}</h4>
                                                @if($timeSlot)
                                                    <div class="tt-curriculum-module-time">
                                                        <i class="fas fa-clock"></i> {{ $timeSlot }}
                                                    </div>
                                                @endif
                                                @if($unit->description)
                                                    <p class="tt-curriculum-module-description" style="color: var(--tt-text-muted-color, #8f8f8f);">{{ $unit->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Sidebar -->
                <div class="tt-col-lg-4">
                    <div class="tt-curriculum-sidebar">
                        
                        <!-- Course Summary -->
                        <div class="tt-curriculum-sidebar-box tt-anim-fadeinup margin-bottom-40">
                            <h4 class="tt-curriculum-sidebar-title curriculum-heading">Course Summary</h4>
                            <div class="tt-curriculum-stats">
                                <div class="tt-curriculum-stat-item">
                                    <div class="tt-curriculum-stat-label">Total Modules</div>
                                    <div class="tt-curriculum-stat-value">{{ $course->units->count() }}</div>
                                </div>
                                @if($course->duration)
                                    <div class="tt-curriculum-stat-item">
                                        <div class="tt-curriculum-stat-label">Duration</div>
                                        <div class="tt-curriculum-stat-value">{{ $course->duration }} Days</div>
                                    </div>
                                @endif
                                @if($course->quizzes->count() > 0)
                                    <div class="tt-curriculum-stat-item">
                                        <div class="tt-curriculum-stat-label">Quizzes</div>
                                        <div class="tt-curriculum-stat-value">{{ $course->quizzes->count() }}</div>
                                    </div>
                                @endif
                                @if($course->assignments->count() > 0)
                                    <div class="tt-curriculum-stat-item">
                                        <div class="tt-curriculum-stat-label">Assignments</div>
                                        <div class="tt-curriculum-stat-value">{{ $course->assignments->count() }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Course Information -->
                        <div class="tt-curriculum-sidebar-box tt-anim-fadeinup margin-bottom-40">
                            <h4 class="tt-curriculum-sidebar-title curriculum-heading">Course Information</h4>
                            <div class="tt-box tt-box-border">
                                <ul class="tt-list">
                                    @if($course->duration)
                                        <li><strong>Duration:</strong> {{ $course->duration }} Days</li>
                                    @endif
                                    <li><strong>Format:</strong> Intensive Workshop</li>
                                    <li><strong>Assessment:</strong> Practical Project</li>
                                    <li><strong>Certification:</strong> Professional Development</li>
                                    <li><strong>Enhances:</strong> Existing SAQA Qualifications</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Pricing -->
                        @if(!$course->isFree())
                            <div class="tt-curriculum-sidebar-box tt-anim-fadeinup margin-bottom-40">
                                <h4 class="tt-curriculum-sidebar-title curriculum-heading">Pricing</h4>
                                <div class="tt-box tt-box-border">
                                    <ul class="tt-list">
                                        <li><strong>Price:</strong> R{{ number_format($course->price, 2) }}</li>
                                        <li><em>Includes all course materials and certification</em></li>
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <!-- Enrollment CTA -->
                        @if(!$isEnrolled)
                            <div class="tt-curriculum-sidebar-box tt-anim-fadeinup">
                                <a href="{{ route('courses.verify', $course) }}" class="tt-btn tt-btn-primary tt-btn-full tt-magnetic-item">
                                    <span data-hover="Start Course">Start Course</span>
                                </a>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->
    @endif

    <!-- =======================
    ///// Begin tt-section (Course Members) /////
    ============================ -->
    @if($courseMembers && ($isEnrolled || $isFacilitator))
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120 border-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <h2 class="tt-heading-title tt-text-reveal curriculum-heading margin-bottom-40">Course Members</h2>
                        <div class="tt-box tt-box-border">
                            <div class="tt-box-content">
                                <p class="margin-bottom-30" style="color: var(--tt-text-muted-color, #8f8f8f);">
                                    {{ $courseMembers->count() }} student{{ $courseMembers->count() > 1 ? 's' : '' }} enrolled in this course
                                </p>
                                <div class="tt-row">
                                    @foreach($courseMembers as $member)
                                        <div class="tt-col-md-3 tt-col-sm-6 margin-bottom-20">
                                            <div class="tt-member-card" style="background: var(--tt-dark-color, #121212); border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3)); border-radius: 8px; padding: 20px; text-align: center;">
                                                <div class="tt-member-avatar" style="width: 60px; height: 60px; margin: 0 auto 15px; background: var(--tt-main-color, #bf4a1a); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 24px; font-weight: 700;">
                                                    {{ strtoupper(substr($member->user->name, 0, 1)) }}
                                                </div>
                                                <h4 style="color: var(--tt-text-color, #efedea); margin-bottom: 5px; font-size: 16px;">{{ $member->user->name }}</h4>
                                                <p style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 12px; margin-bottom: 10px;">
                                                    Progress: {{ $member->progress_percentage }}%
                                                </p>
                                                <div class="tt-progress-bar-container" style="background: var(--tt-bg-color, #0a0a0a); border-radius: 10px; height: 6px; overflow: hidden;">
                                                    <div class="tt-progress-bar-fill" style="background: var(--tt-main-color, #bf4a1a); height: 100%; width: {{ $member->progress_percentage }}%;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->
    @endif

    <!-- =======================
    ///// Begin tt-section (Course Reviews) /////
    ============================ -->
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120 border-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-row">
                <div class="tt-col-lg-12">
                    <div class="tt-anim-fadeinup">
                        <h2 class="tt-heading-title tt-text-reveal curriculum-heading margin-bottom-40">Course Reviews</h2>
                        
                        @if($totalReviews > 0)
                            <div class="tt-box tt-box-border margin-bottom-40">
                                <div class="tt-box-content">
                                    <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 30px;">
                                        <div style="text-align: center;">
                                            <div style="font-size: 48px; font-weight: 700; color: var(--tt-main-color, #bf4a1a); line-height: 1;">
                                                {{ number_format($averageRating, 1) }}
                                            </div>
                                            <div class="star-rating" style="margin: 10px 0;">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= floor($averageRating))
                                                        <i class="fas fa-star" style="color: #ffc107;"></i>
                                                    @elseif($i - 0.5 <= $averageRating)
                                                        <i class="fas fa-star-half-alt" style="color: #ffc107;"></i>
                                                    @else
                                                        <i class="far fa-star" style="color: #ffc107;"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <div style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 14px;">
                                                Based on {{ $totalReviews }} review{{ $totalReviews > 1 ? 's' : '' }}
                                            </div>
                                        </div>
                                        <div style="flex: 1;">
                                            @for($rating = 5; $rating >= 1; $rating--)
                                                @php
                                                    $count = $course->approvedReviews()->where('rating', $rating)->count();
                                                    $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                                                @endphp
                                                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                                                    <div style="width: 60px; text-align: right; color: var(--tt-text-color, #efedea); font-size: 14px;">
                                                        {{ $rating }} <i class="fas fa-star" style="color: #ffc107; font-size: 12px;"></i>
                                                    </div>
                                                    <div style="flex: 1; background: var(--tt-bg-color, #0a0a0a); border-radius: 10px; height: 8px; overflow: hidden;">
                                                        <div style="background: var(--tt-main-color, #bf4a1a); height: 100%; width: {{ $percentage }}%;"></div>
                                                    </div>
                                                    <div style="width: 40px; text-align: left; color: var(--tt-text-muted-color, #8f8f8f); font-size: 12px;">
                                                        {{ $count }}
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tt-reviews-list">
                                @foreach($course->approvedReviews->take(10) as $review)
                                    <div class="tt-box tt-box-border margin-bottom-20">
                                        <div class="tt-box-content">
                                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                                <div>
                                                    <h4 style="color: var(--tt-text-color, #efedea); margin-bottom: 5px;">{{ $review->user->name }}</h4>
                                                    <div class="star-rating">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $review->rating)
                                                                <i class="fas fa-star" style="color: #ffc107; font-size: 14px;"></i>
                                                            @else
                                                                <i class="far fa-star" style="color: #ffc107; font-size: 14px;"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                </div>
                                                <div style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 12px;">
                                                    {{ $review->created_at->format('M d, Y') }}
                                                </div>
                                            </div>
                                            @if($review->review)
                                                <p style="color: var(--tt-text-color, #efedea); line-height: 1.6;">{{ $review->review }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="tt-box tt-box-border">
                                <div class="tt-box-content">
                                    <div class="tt-empty-state" style="padding: 40px; text-align: center;">
                                        <i class="fas fa-star" style="font-size: 48px; color: var(--tt-text-muted-color, #8f8f8f); margin-bottom: 20px;"></i>
                                        <h3 style="color: var(--tt-text-color, #efedea); margin-bottom: 10px;">No Reviews Yet</h3>
                                        <p style="color: var(--tt-text-muted-color, #8f8f8f);">Be the first to review this course!</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($isEnrolled && !$course->reviews()->where('user_id', Auth::id())->exists())
                            <div class="tt-box tt-box-border margin-top-40">
                                <div class="tt-box-content">
                                    <h3 class="margin-bottom-20" style="color: var(--tt-text-color, #efedea);">Write a Review</h3>
                                    @if(session('error'))
                                        <div class="alert alert-danger margin-bottom-20">
                                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                        </div>
                                    @endif
                                    <form method="POST" action="{{ route('courses.reviews.store', $course) }}">
                                        @csrf
                                        <div class="tt-form-group margin-bottom-20">
                                            <label class="tt-form-label" style="color: var(--tt-text-color, #efedea);">Rating *</label>
                                            <div class="star-rating-input" style="display: flex; gap: 5px; margin-top: 10px; flex-direction: row-reverse; justify-content: flex-end;">
                                                @for($i = 5; $i >= 1; $i--)
                                                    <input type="radio" name="rating" value="{{ $i }}" id="rating-{{ $i }}" required style="display: none;">
                                                    <label for="rating-{{ $i }}" class="star-label" data-rating="{{ $i }}" style="font-size: 32px; color: #ffc107; cursor: pointer; transition: all 0.2s;">
                                                        <i class="far fa-star"></i>
                                                    </label>
                                                @endfor
                                            </div>
                                            <small style="color: var(--tt-text-muted-color, #8f8f8f); display: block; margin-top: 5px;">Click a star to rate</small>
                                        </div>
                                        <div class="tt-form-group margin-bottom-20">
                                            <label for="review" class="tt-form-label" style="color: var(--tt-text-color, #efedea);">Your Review</label>
                                            <textarea id="review" name="review" class="tt-form-input" rows="5" placeholder="Share your experience with this course..."></textarea>
                                        </div>
                                        <button type="submit" class="tt-btn tt-btn-primary">
                                            <span>Submit Review</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->

    <!-- =======================
    ///// Begin tt-section (Next Course) /////
    ============================ -->
    <div class="tt-section padding-top-xlg-120 padding-bottom-xlg-140 border-top">
        <div class="tt-section-inner tt-wrap">
            <div class="tt-next-project">
                <div class="tt-row">
                    <div class="tt-col-md-7">
                        <div class="tt-next-project-caption">
                            <div class="tt-np-top tt-anim-fadeinup">
                                <a href="{{ route('courses.index') }}" class="tt-btn tt-btn-link">
                                    <span data-hover="All Courses">All Courses</span>
                                    <span class="tt-btn-icon"><i class="fas fa-arrow-right"></i></span>
                                </a>
                            </div>
                            <h3 class="tt-np-title tt-text-reveal">Browse<br> More Courses</h3>
                        </div>
                    </div>
                    <div class="tt-col-md-5 tt-align-self-center">
                        <div class="tt-next-project-item">
                            <a href="{{ route('courses.index') }}" class="tt-npi-image" data-cursor="View<br>Courses">
                                <figure class="tt-npi-image-inner">
                                    <img src="{{ asset('assets/img/portfolio/800/finance.jpg') }}" class="tt-anim-zoomin" loading="lazy" alt="All Courses">
                                </figure>
                            </a>
                            <div class="tt-npi-caption">
                                <div class="tt-npi-title">
                                    <a href="{{ route('courses.index') }}">All Courses</a>
                                </div>
                                <div class="tt-npi-categories-wrap">
                                    <div class="tt-npi-category">AI Training</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End tt-section -->

</div>
<!-- End page content -->

@endsection

@push('scripts')
<script>
    // Star rating input functionality
    document.addEventListener('DOMContentLoaded', function() {
        const starInputs = document.querySelectorAll('.star-rating-input input[type="radio"]');
        const starLabels = document.querySelectorAll('.star-rating-input .star-label');
        
        starLabels.forEach(function(label) {
            label.addEventListener('mouseenter', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                highlightStars(rating);
            });
            
            label.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                const input = document.getElementById('rating-' + rating);
                input.checked = true;
                highlightStars(rating);
            });
        });
        
        document.querySelector('.star-rating-input').addEventListener('mouseleave', function() {
            const checkedInput = document.querySelector('.star-rating-input input[type="radio"]:checked');
            if (checkedInput) {
                const rating = parseInt(checkedInput.value);
                highlightStars(rating);
            } else {
                highlightStars(0);
            }
        });
        
        function highlightStars(rating) {
            starLabels.forEach(function(label) {
                const labelRating = parseInt(label.getAttribute('data-rating'));
                const icon = label.querySelector('i');
                if (labelRating <= rating) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                }
            });
        }
        
        // Initialize with checked value if any
        const checkedInput = document.querySelector('.star-rating-input input[type="radio"]:checked');
        if (checkedInput) {
            const rating = parseInt(checkedInput.value);
            highlightStars(rating);
        }
    });
</script>
@endpush
