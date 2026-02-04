@extends('layouts.app')

@section('title', $quiz->title . ' - ' . $course->title)

@section('content')
<section class="tt-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></li>
                        <li class="breadcrumb-item active">{{ $quiz->title }}</li>
                    </ol>
                </nav>

                <div class="tt-quiz-header mb-4">
                    <h1>{{ $quiz->title }}</h1>
                    @if($quiz->description)
                        <p class="lead">{{ $quiz->description }}</p>
                    @endif
                </div>

                @if($quiz->instructions)
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle"></i> Instructions</h5>
                        {!! nl2br(e($quiz->instructions)) !!}
                    </div>
                @endif

                <div class="tt-quiz-info mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <p><strong>Duration:</strong> {{ $quiz->duration ? $quiz->duration . ' minutes' : 'No time limit' }}</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Pass Percentage:</strong> {{ $quiz->pass_percentage }}%</p>
                        </div>
                        <div class="col-md-4">
                            <p><strong>Max Attempts:</strong> {{ $quiz->max_attempts }}</p>
                        </div>
                    </div>
                </div>

                @if($bestAttempt)
                    <div class="alert alert-{{ $bestAttempt->isPassed() ? 'success' : 'warning' }}">
                        <h5>Your Best Attempt</h5>
                        <p>Score: {{ $bestAttempt->score }}/{{ $bestAttempt->total_points }} ({{ number_format($bestAttempt->percentage, 1) }}%)</p>
                        <p>Status: <strong>{{ ucfirst($bestAttempt->status) }}</strong></p>
                        <p>Attempts Used: {{ $attempts->count() }}/{{ $quiz->max_attempts }}</p>
                    </div>
                @endif

                @if($canAttempt)
                    <div class="text-center mt-4">
                        <form method="POST" action="{{ route('quizzes.start', [$course, $quiz]) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-play"></i> Start Quiz
                            </button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <p>You have reached the maximum number of attempts for this quiz.</p>
                        @if($bestAttempt)
                            <a href="{{ route('quizzes.results', [$course, $quiz, $bestAttempt]) }}" class="btn btn-outline-primary">
                                View Results
                            </a>
                        @endif
                    </div>
                @endif

                @if($attempts->count() > 0)
                    <div class="tt-quiz-attempts mt-5">
                        <h4>Previous Attempts</h4>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Attempt</th>
                                    <th>Score</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attempts as $attempt)
                                    <tr>
                                        <td>#{{ $attempt->attempt_number }}</td>
                                        <td>{{ $attempt->score }}/{{ $attempt->total_points }}</td>
                                        <td><span class="badge bg-{{ $attempt->isPassed() ? 'success' : 'danger' }}">{{ ucfirst($attempt->status) }}</span></td>
                                        <td>{{ $attempt->completed_at ? $attempt->completed_at->format('M d, Y') : 'In Progress' }}</td>
                                        <td>
                                            <a href="{{ route('quizzes.results', [$course, $quiz, $attempt]) }}" class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
