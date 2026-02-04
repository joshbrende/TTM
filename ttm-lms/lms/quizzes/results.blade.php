@extends('layouts.app')

@section('title', 'Quiz Results: ' . $quiz->title)

@section('content')
<section class="tt-section">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('quizzes.show', [$course, $quiz]) }}">{{ $quiz->title }}</a></li>
                        <li class="breadcrumb-item active">Results</li>
                    </ol>
                </nav>

                <div class="tt-quiz-results-header mb-4 text-center">
                    <h1>Quiz Results</h1>
                    <h2>{{ $quiz->title }}</h2>
                </div>

                <!-- Results Summary -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h3 class="mb-3">Your Score</h3>
                        <div class="tt-score-display mb-4">
                            <div class="tt-score-circle" style="width: 150px; height: 150px; border-radius: 50%; border: 10px solid {{ $attempt->isPassed() ? '#28a745' : '#dc3545' }}; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                <div>
                                    <div style="font-size: 2.5rem; font-weight: bold;">{{ number_format($attempt->percentage, 1) }}%</div>
                                    <div style="font-size: 0.9rem;">{{ $attempt->score }}/{{ $attempt->total_points }}</div>
                                </div>
                            </div>
                        </div>
                        <p class="lead">
                            <span class="badge bg-{{ $attempt->isPassed() ? 'success' : 'danger' }} p-3" style="font-size: 1.2rem;">
                                {{ $attempt->isPassed() ? 'PASSED' : 'FAILED' }}
                            </span>
                        </p>
                        <p class="mt-3">
                            <strong>Pass Percentage Required:</strong> {{ $quiz->pass_percentage }}%<br>
                            <strong>Time Taken:</strong> {{ gmdate('H:i:s', $attempt->time_taken) }}<br>
                            <strong>Attempt Number:</strong> {{ $attempt->attempt_number }}
                        </p>
                    </div>
                </div>

                @if($quiz->show_results)
                    <!-- Question Review -->
                    <div class="tt-question-review">
                        <h3 class="mb-4">Question Review</h3>
                        @foreach($quiz->questions as $question)
                            @php
                                $userAnswer = $attempt->answers[$question->id] ?? null;
                                $isCorrect = $userAnswer && $question->isCorrect($userAnswer);
                            @endphp
                            <div class="card mb-3 {{ $isCorrect ? 'border-success' : 'border-danger' }}">
                                <div class="card-header {{ $isCorrect ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><strong>Question {{ $loop->iteration }}</strong> ({{ $question->points }} points)</span>
                                        <span>
                                            @if($isCorrect)
                                                <i class="fas fa-check-circle"></i> Correct
                                            @else
                                                <i class="fas fa-times-circle"></i> Incorrect
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="lead">{{ $question->question }}</p>
                                    
                                    @if($question->type === 'multiple_choice' || $question->type === 'true_false')
                                        <div class="tt-answer-review">
                                            <p><strong>Your Answer:</strong> 
                                                <span class="{{ $isCorrect ? 'text-success' : 'text-danger' }}">
                                                    {{ $userAnswer ?? 'Not answered' }}
                                                </span>
                                            </p>
                                            @if($quiz->show_correct_answers)
                                                <p><strong>Correct Answer:</strong> 
                                                    <span class="text-success">
                                                        {{ is_array($question->correct_answers) ? implode(', ', $question->correct_answers) : $question->correct_answers }}
                                                    </span>
                                                </p>
                                            @endif
                                        </div>
                                    @else
                                        <div class="tt-answer-review">
                                            <p><strong>Your Answer:</strong></p>
                                            <p class="border p-3 bg-light">{{ $userAnswer ?? 'Not answered' }}</p>
                                        </div>
                                    @endif

                                    @if($question->explanation && $quiz->show_correct_answers)
                                        <div class="alert alert-info mt-3">
                                            <strong>Explanation:</strong> {{ $question->explanation }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($attempt->instructor_feedback)
                    <div class="card mt-4">
                        <div class="card-header bg-info text-white">
                            <h5><i class="fas fa-comment"></i> Instructor Feedback</h5>
                        </div>
                        <div class="card-body">
                            <p>{{ $attempt->instructor_feedback }}</p>
                        </div>
                    </div>
                @endif

                <div class="text-center mt-5">
                    <a href="{{ route('courses.learn', $course) }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-arrow-left"></i> Back to Course
                    </a>
                    @if($quiz->canAttempt(Auth::id()) && !$attempt->isPassed())
                        <a href="{{ route('quizzes.start', [$course, $quiz]) }}" class="btn btn-success btn-lg">
                            <i class="fas fa-redo"></i> Retake Quiz
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
