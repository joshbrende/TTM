@extends('layouts.app')

@section('title', 'Learning: ' . $course->title . ' - TTM Group LMS')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
<style>
    .tt-learning-container {
        display: flex;
        gap: 30px;
        min-height: calc(100vh - 200px);
    }
    .tt-learning-sidebar {
        width: 320px;
        flex-shrink: 0;
        position: sticky;
        top: 100px;
        height: fit-content;
        max-height: calc(100vh - 120px);
        overflow-y: auto;
    }
    .tt-learning-main {
        flex: 1;
        min-width: 0;
    }
    .tt-progress-card {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
    }
    .tt-progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .tt-progress-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--tt-text-color, #efedea);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .tt-progress-percentage {
        font-size: 32px;
        font-weight: 700;
        color: var(--tt-main-color, #bf4a1a);
        font-family: var(--tt-alter-font, "Big Shoulders Display", sans-serif);
    }
    .tt-progress-bar-container {
        background: var(--tt-bg-color, #0a0a0a);
        border-radius: 10px;
        height: 12px;
        overflow: hidden;
        margin-bottom: 15px;
    }
    .tt-progress-bar-fill {
        background: linear-gradient(90deg, var(--tt-main-color, #bf4a1a), #d85a2a);
        height: 100%;
        transition: width 0.5s ease;
        border-radius: 10px;
    }
    .tt-progress-stats {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--tt-text-muted-color, #8f8f8f);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .tt-curriculum-nav {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
        padding: 20px;
    }
    .tt-curriculum-nav-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
    }
    .tt-curriculum-nav-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--tt-text-color, #efedea);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .tt-curriculum-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .tt-curriculum-nav-item {
        margin-bottom: 8px;
    }
    .tt-curriculum-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        color: var(--tt-text-muted-color, #8f8f8f);
        border: 1px solid transparent;
    }
    .tt-curriculum-nav-link:hover {
        background: var(--tt-bg-color, #0a0a0a);
        color: var(--tt-text-color, #efedea);
        border-color: var(--tt-border-color, rgba(133, 133, 133, 0.3));
        transform: translateX(5px);
    }
    .tt-curriculum-nav-link.active {
        background: rgba(191, 74, 26, 0.1);
        border-color: var(--tt-main-color, #bf4a1a);
        color: var(--tt-text-color, #efedea);
    }
    .tt-curriculum-nav-link.completed {
        color: #22c55e;
    }
    .tt-curriculum-nav-link.completed .tt-nav-icon {
        color: #22c55e;
    }
    .tt-nav-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .tt-nav-number {
        font-size: 11px;
        font-weight: 700;
        color: var(--tt-text-muted-color, #8f8f8f);
        min-width: 20px;
    }
    .tt-nav-title {
        flex: 1;
        font-size: 13px;
        line-height: 1.4;
    }
    .tt-learning-header {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
    }
    .tt-learning-breadcrumb {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--tt-text-muted-color, #8f8f8f);
    }
    .tt-learning-breadcrumb a {
        color: var(--tt-main-color, #bf4a1a);
        text-decoration: none;
        transition: opacity 0.3s;
    }
    .tt-learning-breadcrumb a:hover {
        opacity: 0.8;
    }
    .tt-learning-breadcrumb-separator {
        color: var(--tt-text-muted-color, #8f8f8f);
    }
    .tt-unit-title {
        font-size: 32px;
        font-weight: 700;
        color: var(--tt-text-color, #efedea);
        margin-bottom: 10px;
        line-height: 1.3;
    }
    .tt-unit-meta {
        display: flex;
        align-items: center;
        gap: 20px;
        font-size: 14px;
        color: var(--tt-text-muted-color, #8f8f8f);
    }
    .tt-unit-meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tt-learning-content-box {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
        padding: 40px;
        margin-bottom: 30px;
    }
    .tt-unit-content {
        color: var(--tt-text-color, #efedea);
        line-height: 1.8;
        font-size: 16px;
    }
    .tt-unit-content h1,
    .tt-unit-content h2,
    .tt-unit-content h3,
    .tt-unit-content h4 {
        color: var(--tt-text-color, #efedea);
        margin-top: 30px;
        margin-bottom: 15px;
        font-weight: 600;
    }
    .tt-unit-content p {
        margin-bottom: 20px;
    }
    .tt-unit-content ul,
    .tt-unit-content ol {
        margin-bottom: 20px;
        padding-left: 30px;
    }
    .tt-unit-content li {
        margin-bottom: 10px;
    }
    .tt-unit-video-wrapper {
        background: #000;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 30px;
    }
    .tt-unit-video-wrapper video {
        width: 100%;
        max-height: 600px;
    }
    .tt-unit-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px;
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 12px;
    }
    .tt-unit-nav-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .tt-unit-nav-btn.prev {
        background: var(--tt-bg-color, #0a0a0a);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        color: var(--tt-text-color, #efedea);
    }
    .tt-unit-nav-btn.prev:hover {
        border-color: var(--tt-main-color, #bf4a1a);
        transform: translateX(-3px);
    }
    .tt-unit-nav-btn.next {
        background: var(--tt-main-color, #bf4a1a);
        color: #fff;
    }
    .tt-unit-nav-btn.next:hover {
        background: #a03d1a;
        transform: translateX(3px);
    }
    .tt-complete-btn {
        background: #22c55e;
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tt-complete-btn:hover {
        background: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(34, 197, 94, 0.3);
    }
    .tt-course-complete {
        text-align: center;
        padding: 60px 40px;
        background: var(--tt-dark-color, #121212);
        border: 2px solid var(--tt-main-color, #bf4a1a);
        border-radius: 12px;
    }
    .tt-course-complete-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 30px;
        background: rgba(34, 197, 94, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .tt-course-complete-icon i {
        font-size: 48px;
        color: #22c55e;
    }
    .tt-quiz-assignment-list {
        margin-top: 30px;
    }
    .tt-quiz-assignment-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 20px;
        background: var(--tt-bg-color, #0a0a0a);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 8px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
    }
    .tt-quiz-assignment-item:hover {
        border-color: var(--tt-main-color, #bf4a1a);
        transform: translateX(5px);
    }
    .tt-quiz-assignment-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .tt-quiz-assignment-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--tt-main-color, #bf4a1a);
        border-radius: 8px;
        color: #fff;
        font-size: 18px;
    }
    @media (max-width: 1024px) {
        .tt-learning-container {
            flex-direction: column;
        }
        .tt-learning-sidebar {
            width: 100%;
            position: static;
            max-height: none;
        }
    }
</style>
@endpush

@section('content')

<!-- =======================
///// Begin tt-section (Learning Interface) /////
============================ -->
<div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
    <div class="tt-section-inner tt-wrap">
        
        <div class="tt-learning-container">
            
            <!-- Sidebar -->
            <div class="tt-learning-sidebar">
                
                <!-- Progress Card -->
                <div class="tt-progress-card">
                    <div class="tt-progress-header">
                        <div class="tt-progress-title">Course Progress</div>
                        <div class="tt-progress-percentage">{{ $enrollment->progress_percentage }}%</div>
                    </div>
                    <div class="tt-progress-bar-container">
                        <div class="tt-progress-bar-fill" style="width: {{ $enrollment->progress_percentage }}%"></div>
                    </div>
                    <div class="tt-progress-stats">
                        <span>{{ count($enrollment->completed_units ?? []) }} of {{ $course->units->count() }} Units</span>
                        <span>{{ $course->duration ?? 3 }} Days</span>
                    </div>
                </div>

                <!-- Course Navigation -->
                <div class="tt-curriculum-nav">
                    <div class="tt-curriculum-nav-header">
                        <div class="tt-curriculum-nav-title">
                            <i class="fas fa-list"></i> Course Content
                        </div>
                    </div>
                    <ul class="tt-curriculum-nav-list">
                        @php
                            $completedUnits = $enrollment->completed_units ?? [];
                            $currentUnitId = $currentUnit->id ?? null;
                        @endphp
                        @foreach($course->units->sortBy('order') as $unit)
                            @php
                                $isCompleted = in_array($unit->id, $completedUnits);
                                $isActive = $currentUnitId && $unit->id == $currentUnitId;
                            @endphp
                            <li class="tt-curriculum-nav-item">
                                <a href="{{ route('units.show', [$course, $unit]) }}" 
                                   class="tt-curriculum-nav-link {{ $isActive ? 'active' : '' }} {{ $isCompleted ? 'completed' : '' }}">
                                    <div class="tt-nav-icon">
                                        @if($isCompleted)
                                            <i class="fas fa-check-circle"></i>
                                        @elseif($isActive)
                                            <i class="fas fa-play-circle"></i>
                                        @else
                                            <i class="far fa-circle"></i>
                                        @endif
                                    </div>
                                    <div class="tt-nav-number">{{ $unit->order }}</div>
                                    <div class="tt-nav-title">{{ $unit->title }}</div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Quizzes & Assignments -->
                @if($course->quizzes && $course->quizzes->count() > 0 || ($course->assignments && $course->assignments->count() > 0))
                    <div class="tt-curriculum-nav margin-top-30">
                        <div class="tt-curriculum-nav-header">
                            <div class="tt-curriculum-nav-title">
                                <i class="fas fa-tasks"></i> Assessments
                            </div>
                        </div>
                        <ul class="tt-curriculum-nav-list">
                            @if($course->quizzes)
                                @foreach($course->quizzes as $quiz)
                                    <li class="tt-curriculum-nav-item">
                                        <a href="{{ route('quizzes.show', [$course, $quiz]) }}" class="tt-curriculum-nav-link">
                                            <div class="tt-nav-icon">
                                                <i class="fas fa-question-circle"></i>
                                            </div>
                                            <div class="tt-nav-title">{{ $quiz->title }}</div>
                                            <div style="font-size: 11px; color: var(--tt-text-muted-color, #8f8f8f);">
                                                @if(isset($quiz->assessment_type) && $quiz->assessment_type === 'formative')
                                                    <span style="color: #22c55e;">Formative</span>
                                                @elseif(isset($quiz->assessment_type) && $quiz->assessment_type === 'summative')
                                                    <span style="color: var(--tt-main-color, #bf4a1a);">Summative</span>
                                                @endif
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                            @if($course->assignments)
                                @foreach($course->assignments as $assignment)
                                    <li class="tt-curriculum-nav-item">
                                        <a href="{{ route('assignments.show', [$course, $assignment]) }}" class="tt-curriculum-nav-link">
                                            <div class="tt-nav-icon">
                                                <i class="fas fa-file-alt"></i>
                                            </div>
                                            <div class="tt-nav-title">{{ $assignment->title }}</div>
                                            <div style="font-size: 11px; color: var(--tt-text-muted-color, #8f8f8f);">
                                                @if(isset($assignment->assessment_type) && $assignment->assessment_type === 'formative')
                                                    <span style="color: #22c55e;">Formative</span>
                                                @elseif(isset($assignment->assessment_type) && $assignment->assessment_type === 'summative')
                                                    <span style="color: var(--tt-main-color, #bf4a1a);">Summative</span>
                                                @endif
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                @endif

            </div>

            <!-- Main Content -->
            <div class="tt-learning-main">
                
                @if($currentUnit)
                    <!-- Unit Header -->
                    <div class="tt-learning-header">
                        <div class="tt-learning-breadcrumb">
                            <a href="{{ route('courses.index') }}">Courses</a>
                            <span class="tt-learning-breadcrumb-separator">/</span>
                            <a href="{{ route('courses.show', $course) }}">{{ Str::limit($course->title, 40) }}</a>
                            <span class="tt-learning-breadcrumb-separator">/</span>
                            <span>Unit {{ $currentUnit->order }}</span>
                        </div>
                        <h1 class="tt-unit-title">{{ $currentUnit->title }}</h1>
                        <div class="tt-unit-meta">
                            <div class="tt-unit-meta-item">
                                <i class="fas fa-book"></i>
                                <span>Unit {{ $currentUnit->order }} of {{ $course->units->count() }}</span>
                            </div>
                            @if($currentUnit->unit_type)
                                <div class="tt-unit-meta-item">
                                    <i class="fas fa-{{ $currentUnit->unit_type === 'video' ? 'video' : ($currentUnit->unit_type === 'audio' ? 'headphones' : 'file-alt') }}"></i>
                                    <span>{{ ucfirst($currentUnit->unit_type) }}</span>
                                </div>
                            @endif
                            @php
                                $timeSlot = null;
                                if (preg_match('/\*\*Time Slot:\*\*\s*([^\n]+)/', $currentUnit->content, $matches)) {
                                    $timeSlot = trim($matches[1]);
                                }
                            @endphp
                            @if($timeSlot)
                                <div class="tt-unit-meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ $timeSlot }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Unit Content -->
                    <div class="tt-learning-content-box">
                        @if($currentUnit->unit_type === 'video' && $currentUnit->video_url)
                            <div class="tt-unit-video-wrapper">
                                <video controls class="w-100">
                                    <source src="{{ $currentUnit->video_url }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @elseif($currentUnit->unit_type === 'audio' && $currentUnit->audio_url)
                            <div class="tt-unit-audio-wrapper" style="background: var(--tt-bg-color, #0a0a0a); padding: 30px; border-radius: 8px; margin-bottom: 30px;">
                                <audio controls class="w-100">
                                    <source src="{{ $currentUnit->audio_url }}" type="audio/mpeg">
                                    Your browser does not support the audio tag.
                                </audio>
                            </div>
                        @endif

                        @if($currentUnit->description)
                            <div class="tt-unit-description" style="padding: 20px; background: rgba(191, 74, 26, 0.05); border-left: 4px solid var(--tt-main-color, #bf4a1a); border-radius: 4px; margin-bottom: 30px;">
                                <p style="font-size: 16px; line-height: 1.6; color: var(--tt-text-color, #efedea); margin: 0;">
                                    {{ $currentUnit->description }}
                                </p>
                            </div>
                        @endif

                        <div class="tt-unit-content">
                            {!! $currentUnit->content !!}
                        </div>

                        @if($currentUnit->document_url)
                            <div class="tt-unit-document" style="margin-top: 30px; padding-top: 30px; border-top: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));">
                                <a href="{{ asset('storage/' . $currentUnit->document_url) }}" 
                                   class="tt-btn tt-btn-secondary" 
                                   download
                                   style="display: inline-flex; align-items: center; gap: 10px;">
                                    <i class="fas fa-download"></i>
                                    <span>Download Resource Material</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Unit Navigation -->
                    <div class="tt-unit-actions">
                        <div>
                            @php
                                $previousUnit = $course->units()->where('order', '<', $currentUnit->order)->orderBy('order', 'desc')->first();
                            @endphp
                            @if($previousUnit)
                                <a href="{{ route('units.show', [$course, $previousUnit]) }}" class="tt-unit-nav-btn prev">
                                    <i class="fas fa-arrow-left"></i>
                                    <span>Previous Unit</span>
                                </a>
                            @endif
                        </div>
                        <div style="display: flex; gap: 15px; align-items: center;">
                            @if(!in_array($currentUnit->id, $completedUnits))
                                <form method="POST" action="{{ route('units.complete', [$course, $currentUnit]) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="tt-complete-btn">
                                        <i class="fas fa-check"></i>
                                        <span>Mark as Complete</span>
                                    </button>
                                </form>
                            @else
                                <div style="display: flex; align-items: center; gap: 10px; padding: 12px 24px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 8px; color: #22c55e;">
                                    <i class="fas fa-check-circle"></i>
                                    <span>Completed</span>
                                </div>
                            @endif
                            @php
                                $nextUnit = $course->units()->where('order', '>', $currentUnit->order)->orderBy('order', 'asc')->first();
                            @endphp
                            @if($nextUnit)
                                <a href="{{ route('units.show', [$course, $nextUnit]) }}" class="tt-unit-nav-btn next">
                                    <span>Next Unit</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            @else
                                <a href="{{ route('courses.show', $course) }}" class="tt-unit-nav-btn next">
                                    <span>Course Complete</span>
                                    <i class="fas fa-trophy"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                @else
                    <!-- Course Complete -->
                    <div class="tt-course-complete">
                        <div class="tt-course-complete-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h2 style="color: var(--tt-text-color, #efedea); margin-bottom: 15px; font-size: 36px;">Congratulations!</h2>
                        <p style="color: var(--tt-text-muted-color, #8f8f8f); font-size: 18px; margin-bottom: 30px;">
                            You have successfully completed all units in this course.
                        </p>
                        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                            @if($enrollment->certificates->count() > 0)
                                <a href="{{ route('certificates.show', $enrollment->certificates->first()) }}" class="tt-btn tt-btn-primary">
                                    <i class="fas fa-certificate"></i>
                                    <span>View Certificate</span>
                                </a>
                            @endif
                            <a href="{{ route('courses.show', $course) }}" class="tt-btn tt-btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                <span>Back to Course</span>
                            </a>
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>
</div>
<!-- End tt-section -->

@endsection
