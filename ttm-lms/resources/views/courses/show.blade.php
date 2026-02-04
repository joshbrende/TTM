@extends('layouts.app')

@section('title', $course->title . ' - TTM Group LMS')

@section('description', $course->short_description ?? $course->description)

@section('content')
<!-- Begin page header -->
<section class="tt-page-header">
    <div class="tt-page-header-inner">
        <div class="tt-page-header-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="tt-page-header-title">{{ $course->title }}</h1>
                        <p class="tt-page-header-text">{{ $course->short_description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End page header -->

<!-- Begin course detail section -->
<section class="tt-section">
    <div class="container">
        <div class="row">
            <!-- Course content -->
            <div class="col-md-8">
                @if($course->featured_image)
                    <img src="{{ asset('storage/' . $course->featured_image) }}" alt="{{ $course->title }}" class="img-fluid mb-4">
                @endif

                <div class="tt-content">
                    <h2>About This Course</h2>
                    <div class="tt-text-content">
                        {!! nl2br(e($course->description)) !!}
                    </div>

                    @if($course->video_preview)
                        <div class="tt-video-preview mt-4">
                            <video controls class="w-100">
                                <source src="{{ asset('storage/' . $course->video_preview) }}" type="video/mp4">
                            </video>
                        </div>
                    @endif

                    <!-- Curriculum -->
                    @if($course->units->count() > 0)
                        <div class="tt-course-curriculum mt-5">
                            <h3>Course Curriculum</h3>
                            <ul class="tt-curriculum-list">
                                @foreach($course->units as $unit)
                                    <li>
                                        <i class="fas fa-{{ $unit->unit_type === 'video' ? 'play' : ($unit->unit_type === 'quiz' ? 'question-circle' : 'file-alt') }}"></i>
                                        {{ $unit->title }}
                                        @if($unit->duration)
                                            <span class="tt-duration">{{ $unit->duration }} min</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="tt-sidebar">
                    <div class="tt-widget">
                        <div class="tt-widget-content">
                            @if($isEnrolled)
                                <div class="alert alert-success">
                                    <p><i class="fas fa-check-circle"></i> You are enrolled in this course</p>
                                    <p>Progress: {{ $enrollment->progress_percentage }}%</p>
                                    <a href="{{ route('courses.learn', $course) }}" class="btn btn-primary w-100">Continue Learning</a>
                                </div>
                            @else
                                <div class="tt-course-pricing">
                                    @if($course->isFree())
                                        <h3>Free Course</h3>
                                        <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-lg w-100">Enroll Now</button>
                                        </form>
                                    @else
                                        <h3>R{{ number_format($course->price, 2) }}</h3>
                                        <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-lg w-100">Enroll Now</button>
                                        </form>
                                    @endif
                                </div>
                            @endif

                            <div class="tt-course-info mt-4">
                                <h4>Course Information</h4>
                                <ul class="tt-info-list">
                                    <li><i class="fas fa-user"></i> Instructor: <strong>{{ $course->instructor->name }}</strong></li>
                                    <li><i class="fas fa-clock"></i> Duration: <strong>{{ $course->duration ?? 'N/A' }} days</strong></li>
                                    <li><i class="fas fa-users"></i> Students: <strong>{{ $course->enrollment_count }}</strong></li>
                                    @if($course->rating > 0)
                                        <li><i class="fas fa-star"></i> Rating: <strong>{{ number_format($course->rating, 1) }}/5</strong></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End course detail section -->
@endsection
