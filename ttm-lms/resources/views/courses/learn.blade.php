@extends('layouts.app')

@section('title', 'Learning: ' . $course->title . ' - TTM Group LMS')

@section('content')
<!-- Begin learning interface -->
<section class="tt-section">
    <div class="container">
        <div class="row">
            <!-- Course sidebar -->
            <div class="col-md-3">
                <div class="tt-course-sidebar">
                    <div class="tt-course-progress">
                        <h4>Course Progress</h4>
                        <div class="tt-progress-bar">
                            <div class="tt-progress-fill" style="width: {{ $enrollment->progress_percentage }}%"></div>
                        </div>
                        <p class="text-center mt-2">{{ $enrollment->progress_percentage }}% Complete</p>
                    </div>

                    <div class="tt-course-curriculum-sidebar mt-4">
                        <h5>Course Content</h5>
                        <ul class="tt-curriculum-sidebar-list">
                            @foreach($course->units as $unit)
                                <li class="{{ in_array($unit->id, $enrollment->completed_units ?? []) ? 'completed' : '' }}">
                                    <a href="{{ route('units.show', [$course, $unit]) }}">
                                        <i class="fas fa-{{ in_array($unit->id, $enrollment->completed_units ?? []) ? 'check-circle' : 'circle' }}"></i>
                                        {{ $unit->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main content area -->
            <div class="col-md-9">
                @if($currentUnit)
                    <div class="tt-learning-content">
                        <div class="tt-unit-header">
                            <h2>{{ $currentUnit->title }}</h2>
                            <p class="text-muted">Unit {{ $currentUnit->order }} of {{ $course->units->count() }}</p>
                        </div>

                        <div class="tt-unit-content">
                            @if($currentUnit->unit_type === 'video' && $currentUnit->video_url)
                                <div class="tt-unit-video mb-4">
                                    <video controls class="w-100" style="max-height: 500px;">
                                        <source src="{{ $currentUnit->video_url }}" type="video/mp4">
                                    </video>
                                </div>
                            @elseif($currentUnit->unit_type === 'audio' && $currentUnit->audio_url)
                                <div class="tt-unit-audio mb-4">
                                    <audio controls class="w-100">
                                        <source src="{{ $currentUnit->audio_url }}" type="audio/mpeg">
                                    </audio>
                                </div>
                            @endif

                            <div class="tt-unit-text">
                                {!! nl2br(e($currentUnit->content)) !!}
                            </div>

                            @if($currentUnit->document_url)
                                <div class="tt-unit-document mt-4">
                                    <a href="{{ asset('storage/' . $currentUnit->document_url) }}" class="btn btn-secondary" download>
                                        <i class="fas fa-download"></i> Download Document
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="tt-unit-actions mt-4">
                            <form method="POST" action="{{ route('units.complete', [$course, $currentUnit]) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Mark as Complete
                                </button>
                            </form>

                            @if($currentUnit->getNextUnit())
                                <a href="{{ route('units.show', [$course, $currentUnit->getNextUnit()]) }}" class="btn btn-primary">
                                    Next Unit <i class="fas fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <h4>Course Complete!</h4>
                        <p>Congratulations! You have completed all units in this course.</p>
                        @if($enrollment->certificates->count() > 0)
                            <a href="{{ route('certificates.show', $enrollment->certificates->first()) }}" class="btn btn-primary">
                                View Certificate
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<!-- End learning interface -->
@endsection

@push('styles')
<style>
.tt-course-progress {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.tt-progress-bar {
    width: 100%;
    height: 20px;
    background: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}
.tt-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #007bff, #0056b3);
    transition: width 0.3s ease;
}
.tt-curriculum-sidebar-list {
    list-style: none;
    padding: 0;
}
.tt-curriculum-sidebar-list li {
    padding: 10px;
    border-bottom: 1px solid #e9ecef;
}
.tt-curriculum-sidebar-list li.completed {
    background: #d4edda;
}
.tt-curriculum-sidebar-list li a {
    color: #333;
    text-decoration: none;
}
</style>
@endpush
