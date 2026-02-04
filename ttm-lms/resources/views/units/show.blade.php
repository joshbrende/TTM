@extends('layouts.app')

@section('title', $unit->title . ' - ' . $course->title)

@section('content')
<section class="tt-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></li>
                        <li class="breadcrumb-item active">{{ $unit->title }}</li>
                    </ol>
                </nav>

                <div class="tt-unit-header mb-4">
                    <h1>{{ $unit->title }}</h1>
                    <p class="text-muted">Unit {{ $unit->order }} of {{ $course->units->count() }} | {{ $course->title }}</p>
                </div>

                @if($unit->unit_type === 'video' && $unit->video_url)
                    <div class="tt-unit-video mb-4">
                        <video controls class="w-100" style="max-height: 600px; background: #000;">
                            <source src="{{ $unit->video_url }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                @elseif($unit->unit_type === 'audio' && $unit->audio_url)
                    <div class="tt-unit-audio mb-4">
                        <audio controls class="w-100">
                            <source src="{{ $unit->audio_url }}" type="audio/mpeg">
                            Your browser does not support the audio tag.
                        </audio>
                    </div>
                @endif

                @if($unit->description)
                    <div class="tt-unit-description mb-4">
                        <p class="lead">{{ $unit->description }}</p>
                    </div>
                @endif

                <div class="tt-unit-content">
                    {!! nl2br(e($unit->content)) !!}
                </div>

                @if($unit->document_url)
                    <div class="tt-unit-document mt-4">
                        <a href="{{ asset('storage/' . $unit->document_url) }}" class="btn btn-secondary" download>
                            <i class="fas fa-download"></i> Download Resource
                        </a>
                    </div>
                @endif

                <div class="tt-unit-navigation mt-5 pt-4 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            @if($previousUnit)
                                <a href="{{ route('units.show', [$course, $previousUnit]) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left"></i> Previous Unit
                                </a>
                            @endif
                        </div>
                        <div class="col-md-6 text-end">
                            <form method="POST" action="{{ route('units.complete', [$course, $unit]) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> Mark Complete
                                </button>
                            </form>
                            @if($nextUnit)
                                <a href="{{ route('units.show', [$course, $nextUnit]) }}" class="btn btn-primary">
                                    Next Unit <i class="fas fa-arrow-right"></i>
                                </a>
                            @else
                                <a href="{{ route('courses.learn', $course) }}" class="btn btn-primary">
                                    Back to Course <i class="fas fa-arrow-left"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
