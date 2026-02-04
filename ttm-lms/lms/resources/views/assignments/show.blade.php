@extends('layouts.app')

@section('title', $assignment->title . ' - ' . $course->title)

@section('content')
<section class="tt-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></li>
                        <li class="breadcrumb-item active">{{ $assignment->title }}</li>
                    </ol>
                </nav>

                <div class="tt-assignment-header mb-4">
                    <h1>{{ $assignment->title }}</h1>
                    @if($assignment->description)
                        <p class="lead">{{ $assignment->description }}</p>
                    @endif
                </div>

                @if($assignment->instructions)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Instructions</h5>
                        {!! nl2br(e($assignment->instructions)) !!}
                    </div>
                @endif

                <div class="tt-assignment-info mb-4">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Due Date:</strong> 
                                @if($assignment->due_date)
                                    {{ $assignment->due_date->format('F d, Y h:i A') }}
                                    @if($isOverdue)
                                        <span class="badge bg-danger">Overdue</span>
                                    @endif
                                @else
                                    No due date
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Max Points:</strong> {{ $assignment->max_points }}</p>
                        </div>
                    </div>
                    @if($assignment->allow_file_upload)
                        <div class="mt-2">
                            <p><strong>Allowed File Types:</strong> 
                                {{ $assignment->allowed_file_types ? implode(', ', $assignment->allowed_file_types) : 'All types' }}
                            </p>
                            <p><strong>Max File Size:</strong> {{ $assignment->max_file_size ?? 10 }} MB</p>
                        </div>
                    @endif
                </div>

                @if($submission)
                    <div class="alert alert-{{ $submission->isGraded() ? 'success' : 'info' }}">
                        <h5>Your Submission</h5>
                        <p><strong>Submitted:</strong> {{ $submission->submitted_at->format('F d, Y h:i A') }}</p>
                        <p><strong>Status:</strong> <span class="badge bg-{{ $submission->isGraded() ? 'success' : 'warning' }}">
                            {{ ucfirst($submission->status) }}
                        </span></p>
                        
                        @if($submission->isGraded())
                            <p><strong>Score:</strong> {{ $submission->score }}/{{ $submission->max_points }} 
                                ({{ number_format($submission->getPercentage(), 1) }}%)</p>
                            @if($submission->instructor_feedback)
                                <div class="mt-3">
                                    <strong>Feedback:</strong>
                                    <p>{{ $submission->instructor_feedback }}</p>
                                </div>
                            @endif
                        @endif

                        @if($submission->attachments)
                            <div class="mt-3">
                                <strong>Attachments:</strong>
                                <ul>
                                    @foreach($submission->attachments as $attachment)
                                        <li>
                                            <a href="{{ asset('storage/' . $attachment) }}" download>
                                                {{ basename($attachment) }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @else
                    <form method="POST" action="{{ route('assignments.submit', [$course, $assignment]) }}" 
                          enctype="multipart/form-data">
                        @csrf
                        
                        <div class="form-group mb-3">
                            <label for="content"><strong>Your Answer/Response *</strong></label>
                            <textarea class="form-control" name="content" id="content" rows="10" 
                                      placeholder="Enter your assignment response here..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($assignment->allow_file_upload)
                            <div class="form-group mb-3">
                                <label for="attachments"><strong>Attachments</strong></label>
                                <input type="file" class="form-control" name="attachments[]" id="attachments" 
                                       multiple accept="{{ $assignment->allowed_file_types ? '.' . implode(',.', $assignment->allowed_file_types) : '*' }}">
                                <small class="form-text text-muted">
                                    Max file size: {{ $assignment->max_file_size ?? 10 }} MB
                                    @if($assignment->allowed_file_types)
                                        | Allowed types: {{ implode(', ', $assignment->allowed_file_types) }}
                                    @endif
                                </small>
                                @error('attachments.*')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg" 
                                    onclick="return confirm('Are you sure you want to submit? You cannot edit your submission after this.')">
                                <i class="fas fa-paper-plane"></i> Submit Assignment
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
