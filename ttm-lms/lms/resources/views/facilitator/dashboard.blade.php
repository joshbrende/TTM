@extends('layouts.app')

@section('title', 'Facilitator Dashboard - ' . config('app.name'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
<style>
    .tt-course-performance-card {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .tt-course-performance-card:hover {
        border-color: var(--tt-main-color, #bf4a1a);
        transform: translateX(5px);
    }
    .tt-progress-bar-container {
        background: var(--tt-bg-color, #0a0a0a);
        border-radius: 10px;
        height: 8px;
        overflow: hidden;
        margin-top: 10px;
    }
    .tt-progress-bar-fill {
        background: var(--tt-main-color, #bf4a1a);
        height: 100%;
        transition: width 0.3s ease;
    }
    .tt-activity-item {
        padding: 15px;
        border-bottom: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.2));
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .tt-activity-item:last-child {
        border-bottom: none;
    }
    .tt-activity-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 16px;
        flex-shrink: 0;
    }
    .tt-activity-icon.enrollment {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }
    .tt-activity-icon.submission {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }
    .tt-activity-icon.completion {
        background: rgba(191, 74, 26, 0.2);
        color: #bf4a1a;
    }
    .tt-pending-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        background: var(--tt-main-color, #bf4a1a);
        color: #fff;
    }
</style>
@endpush

@section('content')

<!-- =======================
///// Begin tt-page-header /////
============================ -->
<div class="tt-page-header tt-page-header-style-01">
    <div class="tt-section-inner">
        <div class="tt-page-header-content">
            <h1 class="tt-page-header-title">Facilitator Dashboard</h1>
            <div class="tt-page-header-description">
                <p>Manage your courses, track student progress, and grade submissions</p>
            </div>
        </div>
    </div>
</div>
<!-- End tt-page-header -->

<!-- =======================
///// Begin tt-section (Statistics) /////
============================ -->
<div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
    <div class="tt-section-inner tt-wrap">

        <!-- Statistics Cards -->
        <div class="tt-row margin-bottom-60">
            <div class="tt-col-lg-3 tt-col-md-6 margin-bottom-30">
                <div class="tt-dashboard-stat-card cursor-alter tt-anim-fadeinup">
                    <div class="tt-dsc-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="tt-dsc-content">
                        <div class="tt-dsc-number">{{ $totalCourses }}</div>
                        <div class="tt-dsc-label">Total Courses</div>
                        <div class="tt-dsc-sublabel" style="font-size: 12px; color: #8f8f8f; margin-top: 5px;">
                            {{ $publishedCourses }} Published
                        </div>
                    </div>
                </div>
            </div>

            <div class="tt-col-lg-3 tt-col-md-6 margin-bottom-30">
                <div class="tt-dashboard-stat-card cursor-alter tt-anim-fadeinup">
                    <div class="tt-dsc-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="tt-dsc-content">
                        <div class="tt-dsc-number">{{ $totalEnrollments }}</div>
                        <div class="tt-dsc-label">Total Students</div>
                        <div class="tt-dsc-sublabel" style="font-size: 12px; color: #8f8f8f; margin-top: 5px;">
                            {{ $activeEnrollments }} Active
                        </div>
                    </div>
                </div>
            </div>

            <div class="tt-col-lg-3 tt-col-md-6 margin-bottom-30">
                <div class="tt-dashboard-stat-card cursor-alter tt-anim-fadeinup">
                    <div class="tt-dsc-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="tt-dsc-content">
                        <div class="tt-dsc-number">{{ $completedEnrollments }}</div>
                        <div class="tt-dsc-label">Completed</div>
                        <div class="tt-dsc-sublabel" style="font-size: 12px; color: #8f8f8f; margin-top: 5px;">
                            {{ $completionRate }}% Rate
                        </div>
                    </div>
                </div>
            </div>

            <div class="tt-col-lg-3 tt-col-md-6 margin-bottom-30">
                <div class="tt-dashboard-stat-card cursor-alter tt-anim-fadeinup">
                    <div class="tt-dsc-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="tt-dsc-content">
                        <div class="tt-dsc-number">{{ $pendingAssignments->count() + $pendingQuizAttempts->count() }}</div>
                        <div class="tt-dsc-label">Pending Grading</div>
                        <div class="tt-dsc-sublabel" style="font-size: 12px; color: #8f8f8f; margin-top: 5px;">
                            Needs Review
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tt-row">
            <!-- Left Column: Courses & Performance -->
            <div class="tt-col-lg-8">
                
                <!-- My Courses -->
                <div class="tt-box tt-box-border margin-bottom-40">
                    <div class="tt-box-content">
                        <div class="margin-bottom-30" style="display: flex; justify-content: space-between; align-items: center;">
                            <h2 class="margin-0">My Courses</h2>
                            <a href="{{ route('instructor.courses.index') }}" class="tt-btn tt-btn-secondary tt-btn-sm">
                                <span>Manage Courses</span>
                            </a>
                        </div>

                        @if($courses->count() > 0)
                            @foreach($courses as $course)
                                @php
                                    $performance = $coursePerformance[$course->id] ?? ['avg_progress' => 0, 'completion_count' => 0, 'total_students' => 0];
                                    $isMainInstructor = $course->instructor_id === Auth::id();
                                    $isFacilitator = !$isMainInstructor && $course->facilitators->contains('id', Auth::id());
                                @endphp
                                <div class="tt-course-performance-card">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                        <div style="flex: 1;">
                                            <h4 class="margin-bottom-5">
                                                <a href="{{ route('instructor.courses.show', $course) }}" style="color: var(--tt-text-color, #efedea); text-decoration: none;">
                                                    {{ $course->title }}
                                                </a>
                                            </h4>
                                            <div style="font-size: 12px; color: #8f8f8f; margin-bottom: 10px;">
                                                <span class="badge {{ $course->status === 'published' ? 'badge-success' : 'badge-secondary' }}">
                                                    {{ ucfirst($course->status) }}
                                                </span>
                                                @if($isMainInstructor)
                                                    <span class="badge badge-primary" style="margin-left: 10px; background: var(--tt-main-color, #bf4a1a);">
                                                        Main Instructor
                                                    </span>
                                                @elseif($isFacilitator)
                                                    <span class="badge badge-secondary" style="margin-left: 10px;">
                                                        Facilitator
                                                    </span>
                                                @endif
                                                <span style="margin-left: 10px;">
                                                    {{ $course->enrollments_count }} Students
                                                </span>
                                                <span style="margin-left: 10px;">
                                                    {{ $course->units_count }} Units
                                                </span>
                                            </div>
                                        </div>
                                        <div style="text-align: right;">
                                            <div style="font-size: 24px; font-weight: 700; color: var(--tt-main-color, #bf4a1a);">
                                                {{ $performance['avg_progress'] }}%
                                            </div>
                                            <div style="font-size: 11px; color: #8f8f8f;">Avg Progress</div>
                                        </div>
                                    </div>
                                    
                                    <div class="tt-progress-bar-container">
                                        <div class="tt-progress-bar-fill" style="width: {{ $performance['avg_progress'] }}%"></div>
                                    </div>
                                    
                                    <div style="display: flex; justify-content: space-between; margin-top: 10px; font-size: 12px; color: #8f8f8f;">
                                        <span>{{ $performance['completion_count'] }} Completed</span>
                                        <span>{{ $performance['total_students'] }} Total Students</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="tt-empty-state">
                                <i class="fas fa-book-open"></i>
                                <h3>No Courses Yet</h3>
                                <p>Create your first course to get started.</p>
                                <a href="{{ route('instructor.courses.create') }}" class="tt-btn tt-btn-primary margin-top-20">
                                    <span>Create Course</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Pending Grading -->
                <div class="tt-box tt-box-border">
                    <div class="tt-box-content">
                        <h2 class="margin-bottom-30">Pending Grading</h2>

                        @if($pendingAssignments->count() > 0 || $pendingQuizAttempts->count() > 0)
                            <!-- Pending Assignments -->
                            @if($pendingAssignments->count() > 0)
                                <h4 class="margin-bottom-15" style="font-size: 16px;">Assignments ({{ $pendingAssignments->count() }})</h4>
                                @foreach($pendingAssignments->take(5) as $submission)
                                    <div class="tt-task-list-item" style="margin-bottom: 15px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center;">
                                            <div>
                                                <strong>{{ $submission->user->name }}</strong>
                                                <span style="color: #8f8f8f; margin-left: 10px;">submitted</span>
                                                <strong style="margin-left: 5px;">{{ $submission->assignment->title }}</strong>
                                                <div style="font-size: 12px; color: #8f8f8f; margin-top: 5px;">
                                                    {{ $submission->course->title }} • {{ $submission->submitted_at->diffForHumans() }}
                                                </div>
                                            </div>
                                            <a href="{{ route('instructor.courses.assignments.show', ['course' => $submission->course, 'assignment' => $submission->assignment]) }}" class="tt-btn tt-btn-primary tt-btn-sm">
                                                <span>Grade</span>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                                @if($pendingAssignments->count() > 5)
                                    <div class="text-center margin-top-20">
                                        <a href="{{ route('instructor.courses.index') }}" class="tt-link">View All Assignments</a>
                                    </div>
                                @endif
                            @endif

                            <!-- Pending Quiz Attempts -->
                            @if($pendingQuizAttempts->count() > 0)
                                <h4 class="margin-bottom-15 margin-top-30" style="font-size: 16px;">Quiz Attempts ({{ $pendingQuizAttempts->count() }})</h4>
                                @foreach($pendingQuizAttempts->take(5) as $attempt)
                                    <div class="tt-task-list-item" style="margin-bottom: 15px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center;">
                                            <div>
                                                <strong>{{ $attempt->user->name }}</strong>
                                                <span style="color: #8f8f8f; margin-left: 10px;">completed</span>
                                                <strong style="margin-left: 5px;">{{ $attempt->quiz->title }}</strong>
                                                <div style="font-size: 12px; color: #8f8f8f; margin-top: 5px;">
                                                    {{ $attempt->course->title }} • Score: {{ $attempt->percentage }}% • {{ $attempt->completed_at->diffForHumans() }}
                                                </div>
                                            </div>
                                            <a href="{{ route('instructor.courses.quizzes.show', ['course' => $attempt->course, 'quiz' => $attempt->quiz]) }}" class="tt-btn tt-btn-primary tt-btn-sm">
                                                <span>Review</span>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        @else
                            <div class="tt-empty-state">
                                <i class="fas fa-check-circle"></i>
                                <h3>All Caught Up!</h3>
                                <p>No pending items for grading.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <!-- Right Column: Recent Activity & Enrollments -->
            <div class="tt-col-lg-4">
                
                <!-- Recent Enrollments -->
                <div class="tt-box tt-box-border margin-bottom-40">
                    <div class="tt-box-content">
                        <h3 class="margin-bottom-20">Recent Enrollments</h3>
                        
                        @if($recentEnrollments->count() > 0)
                            @foreach($recentEnrollments->take(8) as $enrollment)
                                <div class="tt-activity-item">
                                    <div class="tt-activity-icon enrollment">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-weight: 600; color: var(--tt-text-color, #efedea);">
                                            {{ $enrollment->user->name }}
                                        </div>
                                        <div style="font-size: 12px; color: #8f8f8f; margin-top: 3px;">
                                            {{ $enrollment->course->title }}
                                        </div>
                                        <div style="font-size: 11px; color: #666; margin-top: 5px;">
                                            {{ $enrollment->enrolled_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="tt-empty-state" style="padding: 20px;">
                                <i class="fas fa-users"></i>
                                <p style="font-size: 14px;">No recent enrollments</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="tt-box tt-box-border">
                    <div class="tt-box-content">
                        <h3 class="margin-bottom-20">Recent Activity</h3>
                        
                        @if($recentActivity->count() > 0)
                            @foreach($recentActivity->take(10) as $activity)
                                <div class="tt-activity-item">
                                    <div class="tt-activity-icon {{ $activity['type'] }}">
                                        @if($activity['type'] === 'enrollment')
                                            <i class="fas fa-user-plus"></i>
                                        @elseif($activity['type'] === 'submission')
                                            <i class="fas fa-file-upload"></i>
                                        @else
                                            <i class="fas fa-trophy"></i>
                                        @endif
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="font-size: 13px; color: var(--tt-text-color, #efedea);">
                                            {{ $activity['message'] }}
                                        </div>
                                        <div style="font-size: 11px; color: #666; margin-top: 3px;">
                                            {{ $activity['time']->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="tt-empty-state" style="padding: 20px;">
                                <i class="fas fa-history"></i>
                                <p style="font-size: 14px;">No recent activity</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
<!-- End tt-section -->

@endsection
