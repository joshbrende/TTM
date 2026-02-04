@extends('layouts.app')

@section('title', 'Taking Quiz: ' . $quiz->title)

@section('content')
<section class="tt-section">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="tt-quiz-timer mb-4">
                    <div class="alert alert-info">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <strong>Time Remaining:</strong> <span id="timer">{{ $quiz->duration ? $quiz->duration * 60 : '∞' }}</span>
                            </div>
                            <div class="col-md-6 text-end">
                                <strong>Question:</strong> <span id="current-question">1</span> of {{ $questions->count() }}
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('quizzes.submit', [$course, $quiz]) }}" id="quiz-form">
                    @csrf
                    <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

                    @foreach($questions as $index => $question)
                        <div class="tt-question-card mb-4" data-question="{{ $index + 1 }}">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Question {{ $index + 1 }} ({{ $question->points }} points)</h5>
                                </div>
                                <div class="card-body">
                                    <p class="lead">{{ $question->question }}</p>

                                    @if($question->type === 'multiple_choice')
                                        <div class="tt-question-options">
                                            @foreach($question->options as $option)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" 
                                                           value="{{ $option }}" id="q{{ $question->id }}_{{ $loop->index }}">
                                                    <label class="form-check-label" for="q{{ $question->id }}_{{ $loop->index }}">
                                                        {{ $option }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @elseif($question->type === 'true_false')
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" 
                                                   value="true" id="q{{ $question->id }}_true">
                                            <label class="form-check-label" for="q{{ $question->id }}_true">True</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" 
                                                   value="false" id="q{{ $question->id }}_false">
                                            <label class="form-check-label" for="q{{ $question->id }}_false">False</label>
                                        </div>
                                    @elseif($question->type === 'short_answer')
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="answers[{{ $question->id }}]" 
                                                   placeholder="Your answer">
                                        </div>
                                    @elseif($question->type === 'essay')
                                        <div class="form-group">
                                            <textarea class="form-control" name="answers[{{ $question->id }}]" rows="5" 
                                                      placeholder="Your answer"></textarea>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('Are you sure you want to submit? You cannot change your answers after submission.')">
                            <i class="fas fa-paper-plane"></i> Submit Quiz
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let timeRemaining = {{ $quiz->duration ? $quiz->duration * 60 : 999999 }};
const timerElement = document.getElementById('timer');

@if($quiz->duration)
function updateTimer() {
    const minutes = Math.floor(timeRemaining / 60);
    const seconds = timeRemaining % 60;
    timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    
    if (timeRemaining <= 0) {
        alert('Time is up! Submitting quiz...');
        document.getElementById('quiz-form').submit();
        return;
    }
    
    timeRemaining--;
}

setInterval(updateTimer, 1000);
updateTimer();
@else
timerElement.textContent = 'No time limit';
@endif
</script>
@endpush
