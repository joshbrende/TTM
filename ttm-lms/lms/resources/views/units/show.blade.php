@extends('layouts.app')

@section('title', $unit->title . ' - ' . $course->title)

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
    .tt-unit-content p,
    .tt-section-text p,
    .tt-subsection-content p {
        margin-bottom: 20px;
        color: var(--tt-text-color, #efedea);
        line-height: 1.8;
    }
    .tt-unit-content ul,
    .tt-unit-content ol,
    .tt-section-text ul,
    .tt-section-text ol,
    .tt-subsection-content ul,
    .tt-subsection-content ol {
        margin-bottom: 25px;
        padding-left: 30px;
    }
    .tt-unit-content li,
    .tt-section-text li,
    .tt-subsection-content li {
        margin-bottom: 12px;
        line-height: 1.7;
        color: var(--tt-text-color, #efedea);
    }
    .tt-section-nav-link:hover {
        background: var(--tt-main-color, #bf4a1a) !important;
        border-color: var(--tt-main-color, #bf4a1a) !important;
        color: #fff !important;
        transform: translateY(-2px);
    }
    .tt-section-card:hover {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        border-color: var(--tt-main-color, #bf4a1a);
    }
    .tt-section-text strong,
    .tt-subsection-content strong {
        color: var(--tt-text-color, #efedea);
        font-weight: 600;
    }
    .tt-section-text em,
    .tt-subsection-content em {
        color: var(--tt-text-muted-color, #8f8f8f);
        font-style: italic;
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
    .tt-content-list {
        list-style-position: outside;
        margin-left: 20px;
    }
    .tt-content-list li {
        margin-bottom: 12px;
        padding-left: 10px;
    }
    .tt-module-section {
        scroll-margin-top: 120px;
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for section navigation
    document.querySelectorAll('.tt-section-nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        });
    });
    
    // Highlight current section on scroll
    const sections = document.querySelectorAll('.tt-module-section');
    const navLinks = document.querySelectorAll('.tt-section-nav-link');
    
    function highlightCurrentSection() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (window.pageYOffset >= sectionTop - 150) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.style.background = 'var(--tt-dark-color, #121212)';
            link.style.borderColor = 'var(--tt-border-color, rgba(133, 133, 133, 0.3))';
            link.style.color = 'var(--tt-text-color, #efedea)';
            if (link.getAttribute('href') === '#' + current) {
                link.style.background = 'rgba(191, 74, 26, 0.2)';
                link.style.borderColor = 'var(--tt-main-color, #bf4a1a)';
            }
        });
    }
    
    window.addEventListener('scroll', highlightCurrentSection);
    highlightCurrentSection();
});
</script>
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
                        @endphp
                        @foreach($course->units->sortBy('order') as $navUnit)
                            @php
                                $isCompleted = in_array($navUnit->id, $completedUnits);
                                $isActive = $unit->id == $navUnit->id;
                            @endphp
                            <li class="tt-curriculum-nav-item">
                                <a href="{{ route('units.show', [$course, $navUnit]) }}" 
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
                                    <div class="tt-nav-number">{{ $navUnit->order }}</div>
                                    <div class="tt-nav-title">{{ $navUnit->title }}</div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Quizzes & Assignments -->
                @if(($course->quizzes && $course->quizzes->count() > 0) || ($course->assignments && $course->assignments->count() > 0))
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
                
                <!-- Unit Header -->
                <div class="tt-learning-header">
                    <div class="tt-learning-breadcrumb">
                        <a href="{{ route('courses.index') }}">Courses</a>
                        <span class="tt-learning-breadcrumb-separator">/</span>
                        <a href="{{ route('courses.show', $course) }}">{{ Str::limit($course->title, 40) }}</a>
                        <span class="tt-learning-breadcrumb-separator">/</span>
                        <a href="{{ route('courses.learn', $course) }}">Learning</a>
                        <span class="tt-learning-breadcrumb-separator">/</span>
                        <span>Unit {{ $unit->order }}</span>
                    </div>
                    <h1 class="tt-unit-title">{{ $unit->title }}</h1>
                    <div class="tt-unit-meta">
                        <div class="tt-unit-meta-item">
                            <i class="fas fa-book"></i>
                            <span>Unit {{ $unit->order }} of {{ $course->units->count() }}</span>
                        </div>
                        @if($unit->unit_type)
                            <div class="tt-unit-meta-item">
                                <i class="fas fa-{{ $unit->unit_type === 'video' ? 'video' : ($unit->unit_type === 'audio' ? 'headphones' : 'file-alt') }}"></i>
                                <span>{{ ucfirst($unit->unit_type) }}</span>
                            </div>
                        @endif
                        @php
                            $timeSlot = null;
                            if (preg_match('/\*\*Time Slot:\*\*\s*([^\n]+)/', $unit->content, $matches)) {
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
                @if($unit->unit_type === 'video' && $unit->video_url)
                    <div class="tt-learning-content-box" style="padding: 0; margin-bottom: 30px;">
                        <div class="tt-unit-video-wrapper">
                            <video controls class="w-100">
                                <source src="{{ $unit->video_url }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                @elseif($unit->unit_type === 'audio' && $unit->audio_url)
                    <div class="tt-learning-content-box" style="margin-bottom: 30px;">
                        <div class="tt-unit-audio-wrapper" style="background: var(--tt-bg-color, #0a0a0a); padding: 30px; border-radius: 8px;">
                            <audio controls class="w-100">
                                <source src="{{ $unit->audio_url }}" type="audio/mpeg">
                                Your browser does not support the audio tag.
                            </audio>
                        </div>
                    </div>
                @endif

                @if($unit->description)
                    <div class="tt-learning-content-box" style="background: linear-gradient(135deg, rgba(191, 74, 26, 0.1) 0%, rgba(216, 90, 42, 0.05) 100%); border-left: 4px solid var(--tt-main-color, #bf4a1a); margin-bottom: 30px;">
                        <div style="display: flex; align-items: start; gap: 15px;">
                            <div style="width: 40px; height: 40px; background: var(--tt-main-color, #bf4a1a); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-info-circle" style="color: #fff; font-size: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <h3 style="color: var(--tt-text-color, #efedea); font-size: 18px; font-weight: 600; margin-bottom: 10px;">Module Overview</h3>
                                <p style="font-size: 16px; line-height: 1.7; color: var(--tt-text-color, #efedea); margin: 0;">
                                    {{ $unit->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @php
                    $sections = \App\Helpers\ContentParser::parseContent($unit->content);
                @endphp
                    
                    @if(count($sections) > 0)
                        <!-- Module Sections Navigation -->
                        <div class="tt-module-sections-nav" style="background: var(--tt-dark-color, #121212); border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3)); border-radius: 12px; padding: 25px; margin-bottom: 30px; position: sticky; top: 100px; z-index: 10;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));">
                                <div style="width: 36px; height: 36px; background: var(--tt-main-color, #bf4a1a); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-list-ol" style="color: #fff; font-size: 16px;"></i>
                                </div>
                                <h3 style="color: var(--tt-text-color, #efedea); font-size: 18px; font-weight: 600; margin: 0;">Module Sections</h3>
                                <span style="margin-left: auto; font-size: 14px; color: var(--tt-text-muted-color, #8f8f8f);">{{ count($sections) }} Sections</span>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                                @foreach($sections as $index => $section)
                                    <a href="#section-{{ $index }}" 
                                       class="tt-section-nav-link"
                                       style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; background: var(--tt-bg-color, #0a0a0a); border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3)); border-radius: 8px; color: var(--tt-text-color, #efedea); text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.3s ease;">
                                        <span style="width: 8px; height: 8px; background: var(--tt-main-color, #bf4a1a); border-radius: 50%; flex-shrink: 0;"></span>
                                        <span>{{ Str::limit($section['title'], 35) }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Module Sections Content -->
                        @foreach($sections as $index => $section)
                            <div id="section-{{ $index }}" class="tt-module-section" style="scroll-margin-top: 100px;">
                                <div class="tt-section-card" style="background: var(--tt-dark-color, #121212); border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3)); border-radius: 15px; padding: 0; margin-bottom: 30px; overflow: hidden; transition: all 0.3s ease;">
                                    
                                    <!-- Section Header -->
                                    <div class="tt-section-header" style="background: linear-gradient(135deg, rgba(191, 74, 26, 0.1) 0%, rgba(216, 90, 42, 0.05) 100%); border-bottom: 2px solid var(--tt-main-color, #bf4a1a); padding: 25px 30px;">
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <div class="tt-section-number" style="width: 50px; height: 50px; background: var(--tt-main-color, #bf4a1a); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 24px; font-weight: 700; font-family: var(--tt-alter-font, 'Big Shoulders Display', sans-serif); flex-shrink: 0;">
                                                {{ $index + 1 }}
                                            </div>
                                            <div style="flex: 1;">
                                                <h2 style="color: var(--tt-text-color, #efedea); font-size: 24px; font-weight: 700; margin: 0; line-height: 1.3;">
                                                    {{ $section['title'] }}
                                                </h2>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Section Content -->
                                    <div class="tt-section-body" style="padding: 30px;">
                                        @if(!empty($section['content']))
                                            <div class="tt-section-text" style="color: var(--tt-text-color, #efedea); line-height: 1.8; font-size: 16px;">
                                                {!! \App\Helpers\ContentParser::formatMarkdown($section['content']) !!}
                                            </div>
                                        @endif

                                        @if(!empty($section['subsections']))
                                            @foreach($section['subsections'] as $subIndex => $subsection)
                                                <div class="tt-subsection" style="margin-top: {{ $subIndex > 0 ? '40px' : '30px' }}; padding-top: {{ $subIndex > 0 ? '30px' : '0' }}; border-top: {{ $subIndex > 0 ? '1px solid var(--tt-border-color, rgba(133, 133, 133, 0.2))' : 'none' }};">
                                                    <h3 style="color: var(--tt-text-color, #efedea); font-size: 20px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
                                                        <span style="width: 6px; height: 6px; background: var(--tt-main-color, #bf4a1a); border-radius: 50%; flex-shrink: 0;"></span>
                                                        {{ $subsection['title'] }}
                                                    </h3>
                                                    <div class="tt-subsection-content" style="color: var(--tt-text-color, #efedea); line-height: 1.8; font-size: 16px; margin-left: 18px;">
                                                        {!! \App\Helpers\ContentParser::formatMarkdown($subsection['content']) !!}
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Fallback for content without sections -->
                        <div class="tt-unit-content" style="color: var(--tt-text-color, #efedea); line-height: 1.8; font-size: 16px;">
                            {!! nl2br(e($unit->content)) !!}
                        </div>
                    @endif

                    @if($unit->document_url)
                        <div class="tt-unit-document" style="margin-top: 30px; padding-top: 30px; border-top: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));">
                            <a href="{{ asset('storage/' . $unit->document_url) }}" 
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
                        @if($previousUnit)
                            <a href="{{ route('units.show', [$course, $previousUnit]) }}" class="tt-unit-nav-btn prev">
                                <i class="fas fa-arrow-left"></i>
                                <span>Previous Unit</span>
                            </a>
                        @endif
                    </div>
                    <div style="display: flex; gap: 15px; align-items: center;">
                        @php
                            $completedUnits = $enrollment->completed_units ?? [];
                            $isCompleted = in_array($unit->id, $completedUnits);
                        @endphp
                        @if(!$isCompleted)
                            <form method="POST" action="{{ route('units.complete', [$course, $unit]) }}" style="display: inline;">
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
                        @if($nextUnit)
                            <a href="{{ route('units.show', [$course, $nextUnit]) }}" class="tt-unit-nav-btn next">
                                <span>Next Unit</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('courses.learn', $course) }}" class="tt-unit-nav-btn next">
                                <span>Back to Course</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        @endif
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
<!-- End tt-section -->

@endsection
