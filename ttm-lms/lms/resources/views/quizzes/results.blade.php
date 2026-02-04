@extends('layouts.app')

@section('title', 'Quiz Results: ' . $quiz->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
<style>
    .tt-quiz-results-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    .tt-results-hero {
        background: linear-gradient(135deg, var(--tt-main-color, #bf4a1a) 0%, #d85a2a 100%);
        border-radius: 20px;
        padding: 60px 40px;
        text-align: center;
        color: #fff;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }
    .tt-results-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    .tt-score-circle-wrapper {
        position: relative;
        display: inline-block;
        margin: 30px 0;
    }
    .tt-score-circle {
        width: 220px;
        height: 220px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }
    .tt-score-circle-inner {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.95);
        color: var(--tt-dark-color, #121212);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }
    .tt-score-percentage {
        font-size: 64px;
        font-weight: 700;
        line-height: 1;
        font-family: var(--tt-alter-font, "Big Shoulders Display", sans-serif);
        background: linear-gradient(135deg, var(--tt-main-color, #bf4a1a), #d85a2a);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .tt-score-points {
        font-size: 18px;
        color: var(--tt-text-muted-color, #8f8f8f);
        margin-top: 10px;
        font-weight: 600;
    }
    .tt-achievement-badge {
        display: inline-block;
        padding: 15px 30px;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        margin: 20px 10px;
        font-size: 18px;
        font-weight: 600;
        backdrop-filter: blur(10px);
        animation: slideInUp 0.6s ease-out;
    }
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .tt-achievement-icon {
        font-size: 32px;
        margin-right: 10px;
        display: inline-block;
        animation: bounce 1s ease-in-out infinite;
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .tt-progress-bar-container {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        height: 30px;
        margin: 30px 0;
        overflow: hidden;
        position: relative;
    }
    .tt-progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #fff, rgba(255, 255, 255, 0.8));
        border-radius: 20px;
        transition: width 2s ease-out;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 15px;
        color: var(--tt-dark-color, #121212);
        font-weight: 700;
        font-size: 14px;
    }
    .tt-stars-container {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin: 30px 0;
    }
    .tt-star {
        font-size: 40px;
        color: rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }
    .tt-star.active {
        color: #FFD700;
        text-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
        animation: starPop 0.5s ease-out;
    }
    @keyframes starPop {
        0% { transform: scale(0); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }
    .tt-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin: 40px 0;
    }
    .tt-stat-card {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .tt-stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--tt-main-color, #bf4a1a);
        box-shadow: 0 10px 30px rgba(191, 74, 26, 0.3);
    }
    .tt-stat-icon {
        font-size: 36px;
        color: var(--tt-main-color, #bf4a1a);
        margin-bottom: 15px;
    }
    .tt-stat-value {
        font-size: 32px;
        font-weight: 700;
        color: var(--tt-text-color, #efedea);
        font-family: var(--tt-alter-font, "Big Shoulders Display", sans-serif);
        margin-bottom: 5px;
    }
    .tt-stat-label {
        font-size: 14px;
        color: var(--tt-text-muted-color, #8f8f8f);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .tt-question-card {
        background: var(--tt-dark-color, #121212);
        border: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .tt-question-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 5px;
        height: 100%;
        transition: width 0.3s ease;
    }
    .tt-question-card.correct::before {
        background: #22c55e;
        width: 5px;
    }
    .tt-question-card.incorrect::before {
        background: #ef4444;
        width: 5px;
    }
    .tt-question-card:hover {
        transform: translateX(5px);
        border-color: var(--tt-main-color, #bf4a1a);
    }
    .tt-question-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--tt-border-color, rgba(133, 133, 133, 0.3));
    }
    .tt-question-number {
        font-size: 18px;
        font-weight: 600;
        color: var(--tt-text-color, #efedea);
    }
    .tt-question-status {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
    }
    .tt-question-status.correct {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.3);
    }
    .tt-question-status.incorrect {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    .tt-question-points {
        font-size: 14px;
        color: var(--tt-main-color, #bf4a1a);
        font-weight: 600;
        margin-left: 10px;
    }
    .tt-answer-comparison {
        background: var(--tt-bg-color, #0a0a0a);
        border-radius: 10px;
        padding: 20px;
        margin-top: 15px;
    }
    .tt-answer-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    .tt-answer-item.your-answer {
        background: rgba(239, 68, 68, 0.1);
        border-left: 3px solid #ef4444;
    }
    .tt-answer-item.correct-answer {
        background: rgba(34, 197, 94, 0.1);
        border-left: 3px solid #22c55e;
    }
    .tt-confetti {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
    }
    .tt-confetti-piece {
        position: absolute;
        width: 10px;
        height: 10px;
        background: var(--tt-main-color, #bf4a1a);
        animation: confettiFall 3s linear forwards;
    }
    @keyframes confettiFall {
        to {
            transform: translateY(100vh) rotate(360deg);
            opacity: 0;
        }
    }
    .tt-celebration-message {
        font-size: 24px;
        font-weight: 700;
        margin: 20px 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        animation: fadeInScale 1s ease-out;
    }
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>
@endpush

@section('content')

<!-- Confetti Animation for Excellent Scores -->
@if($attempt->percentage >= 90)
<div class="tt-confetti" id="confetti-container"></div>
@endif

<!-- =======================
///// Begin tt-section (Quiz Results) /////
============================ -->
<div class="tt-section padding-top-xlg-120 padding-bottom-xlg-120">
    <div class="tt-section-inner tt-wrap">
        <div class="tt-quiz-results-container">
            
            <!-- Hero Results Section -->
            <div class="tt-results-hero">
                <h1 style="font-size: 36px; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                    {{ $attempt->isPassed() ? '🎉 Congratulations!' : '📚 Keep Learning!' }}
                </h1>
                
                <div class="tt-score-circle-wrapper">
                    <div class="tt-score-circle">
                        <div class="tt-score-circle-inner">
                            <div class="tt-score-percentage" id="score-percentage">0%</div>
                            <div class="tt-score-points">{{ $attempt->score }}/{{ $attempt->total_points }} Points</div>
                        </div>
                    </div>
                </div>

                @php
                    $percentage = $attempt->percentage;
                    $stars = 0;
                    $achievement = '';
                    $achievementIcon = '';
                    
                    if ($percentage >= 90) {
                        $stars = 5;
                        $achievement = 'Outstanding Excellence';
                        $achievementIcon = '🏆';
                    } elseif ($percentage >= 80) {
                        $stars = 4;
                        $achievement = 'Excellent Performance';
                        $achievementIcon = '⭐';
                    } elseif ($percentage >= 70) {
                        $stars = 3;
                        $achievement = 'Good Work';
                        $achievementIcon = '👍';
                    } elseif ($percentage >= 60) {
                        $stars = 2;
                        $achievement = 'Keep Improving';
                        $achievementIcon = '📈';
                    } else {
                        $stars = 1;
                        $achievement = 'Practice More';
                        $achievementIcon = '💪';
                    }
                @endphp

                <!-- Star Rating -->
                <div class="tt-stars-container">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="tt-star {{ $i <= $stars ? 'active' : '' }}" style="animation-delay: {{ $i * 0.1 }}s;">
                            ⭐
                        </span>
                    @endfor
                </div>

                <!-- Achievement Badge -->
                <div class="tt-achievement-badge" style="animation-delay: 0.8s;">
                    <span class="tt-achievement-icon">{{ $achievementIcon }}</span>
                    <span>{{ $achievement }}</span>
                </div>

                <!-- Progress Bar -->
                <div class="tt-progress-bar-container">
                    <div class="tt-progress-bar-fill" id="progress-bar" style="width: 0%;">
                        {{ number_format($percentage, 1) }}%
                    </div>
                </div>

                <!-- Celebration Message -->
                @if($attempt->isPassed())
                    <div class="tt-celebration-message">
                        @if($percentage >= 90)
                            Outstanding! You've mastered this module! 🎓
                        @elseif($percentage >= 80)
                            Excellent work! You're on the right track! 🚀
                        @else
                            Well done! You've passed! Keep up the great work! 💪
                        @endif
                    </div>
                @else
                    <div class="tt-celebration-message" style="opacity: 0.9;">
                        Don't worry! Review the material and try again. Every attempt is a learning opportunity! 📚
                    </div>
                @endif
            </div>

            <!-- Statistics Grid -->
            <div class="tt-stats-grid">
                <div class="tt-stat-card">
                    <div class="tt-stat-icon">📊</div>
                    <div class="tt-stat-value">{{ number_format($percentage, 1) }}%</div>
                    <div class="tt-stat-label">Score</div>
                </div>
                <div class="tt-stat-card">
                    <div class="tt-stat-icon">✅</div>
                    <div class="tt-stat-value">{{ $attempt->score }}</div>
                    <div class="tt-stat-label">Points Earned</div>
                </div>
                <div class="tt-stat-card">
                    <div class="tt-stat-icon">⏱️</div>
                    <div class="tt-stat-value">{{ gmdate('i:s', $attempt->time_taken) }}</div>
                    <div class="tt-stat-label">Time Taken</div>
                </div>
                <div class="tt-stat-card">
                    <div class="tt-stat-icon">🔄</div>
                    <div class="tt-stat-value">{{ $attempt->attempt_number }}</div>
                    <div class="tt-stat-label">Attempt #</div>
                </div>
                <div class="tt-stat-card">
                    <div class="tt-stat-icon">🎯</div>
                    <div class="tt-stat-value">{{ $quiz->pass_percentage }}%</div>
                    <div class="tt-stat-label">Pass Required</div>
                </div>
                @php
                    $correctCount = 0;
                    foreach($quiz->questions as $q) {
                        $userAns = $attempt->answers[$q->id] ?? null;
                        if ($userAns && $q->isCorrect($userAns)) {
                            $correctCount++;
                        }
                    }
                @endphp
                <div class="tt-stat-card">
                    <div class="tt-stat-icon">✓</div>
                    <div class="tt-stat-value">{{ $correctCount }}/{{ $quiz->questions->count() }}</div>
                    <div class="tt-stat-label">Correct Answers</div>
                </div>
            </div>

            @if($quiz->show_results)
                <!-- Question Review Section -->
                <div style="margin-top: 50px;">
                    <h2 style="color: var(--tt-text-color, #efedea); margin-bottom: 30px; font-size: 28px; text-align: center;">
                        📝 Question Review
                    </h2>
                    
                    @foreach($quiz->questions as $index => $question)
                        @php
                            $userAnswer = $attempt->answers[$question->id] ?? null;
                            $isCorrect = $userAnswer && $question->isCorrect($userAnswer);
                        @endphp
                        <div class="tt-question-card {{ $isCorrect ? 'correct' : 'incorrect' }}" style="animation-delay: {{ $index * 0.1 }}s;">
                            <div class="tt-question-header">
                                <div class="tt-question-number">
                                    Question {{ $index + 1 }}
                                    <span class="tt-question-points">({{ $question->points }} pts)</span>
                                </div>
                                <div class="tt-question-status {{ $isCorrect ? 'correct' : 'incorrect' }}">
                                    @if($isCorrect)
                                        <i class="fas fa-check-circle"></i>
                                        <span>Correct</span>
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                        <span>Incorrect</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div style="margin-bottom: 20px;">
                                <p style="font-size: 18px; color: var(--tt-text-color, #efedea); line-height: 1.6;">
                                    {{ $question->question }}
                                </p>
                            </div>
                            
                            <div class="tt-answer-comparison">
                                @if($question->type === 'multiple_choice' || $question->type === 'true_false')
                                    <div class="tt-answer-item your-answer">
                                        <i class="fas fa-user-circle" style="color: #ef4444; font-size: 20px;"></i>
                                        <div>
                                            <strong style="color: var(--tt-text-color, #efedea);">Your Answer:</strong>
                                            <div style="color: var(--tt-text-muted-color, #8f8f8f); margin-top: 5px;">
                                                {{ $userAnswer ?? 'Not answered' }}
                                            </div>
                                        </div>
                                    </div>
                                    @if($quiz->show_correct_answers)
                                        <div class="tt-answer-item correct-answer">
                                            <i class="fas fa-check-circle" style="color: #22c55e; font-size: 20px;"></i>
                                            <div>
                                                <strong style="color: var(--tt-text-color, #efedea);">Correct Answer:</strong>
                                                <div style="color: var(--tt-text-muted-color, #8f8f8f); margin-top: 5px;">
                                                    {{ is_array($question->correct_answers) ? implode(', ', $question->correct_answers) : $question->correct_answers }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <div class="tt-answer-item your-answer">
                                        <i class="fas fa-file-alt" style="color: #ef4444; font-size: 20px;"></i>
                                        <div style="width: 100%;">
                                            <strong style="color: var(--tt-text-color, #efedea);">Your Answer:</strong>
                                            <div style="background: var(--tt-bg-color, #0a0a0a); padding: 15px; border-radius: 8px; margin-top: 10px; color: var(--tt-text-color, #efedea);">
                                                {{ $userAnswer ?? 'Not answered' }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            @if($question->explanation && $quiz->show_correct_answers)
                                <div style="background: rgba(191, 74, 26, 0.1); border-left: 4px solid var(--tt-main-color, #bf4a1a); padding: 15px; border-radius: 8px; margin-top: 15px;">
                                    <strong style="color: var(--tt-main-color, #bf4a1a);">💡 Explanation:</strong>
                                    <p style="color: var(--tt-text-color, #efedea); margin-top: 8px; line-height: 1.6;">
                                        {{ $question->explanation }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if($attempt->instructor_feedback)
                <div class="tt-question-card" style="background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.3); margin-top: 40px;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <i class="fas fa-comment" style="font-size: 24px; color: #3b82f6;"></i>
                        <h3 style="color: var(--tt-text-color, #efedea); margin: 0;">Instructor Feedback</h3>
                    </div>
                    <p style="color: var(--tt-text-color, #efedea); line-height: 1.6; font-size: 16px;">
                        {{ $attempt->instructor_feedback }}
                    </p>
                </div>
            @endif

            <!-- Action Buttons -->
            <div style="text-align: center; margin-top: 50px; display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('courses.learn', $course) }}" class="tt-btn tt-btn-primary" style="padding: 15px 40px; font-size: 16px;">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Course</span>
                </a>
                @if($quiz->canAttempt(Auth::id()) && !$attempt->isPassed())
                    <a href="{{ route('quizzes.start', [$course, $quiz]) }}" class="tt-btn tt-btn-secondary" style="padding: 15px 40px; font-size: 16px;">
                        <i class="fas fa-redo"></i>
                        <span>Retake Quiz</span>
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
<!-- End tt-section -->

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate score percentage
    const scoreElement = document.getElementById('score-percentage');
    const progressBar = document.getElementById('progress-bar');
    const targetScore = {{ $attempt->percentage }};
    let currentScore = 0;
    const duration = 2000; // 2 seconds
    const increment = targetScore / (duration / 16); // 60fps
    
    const animateScore = () => {
        if (currentScore < targetScore) {
            currentScore += increment;
            if (currentScore > targetScore) currentScore = targetScore;
            
            scoreElement.textContent = Math.round(currentScore) + '%';
            progressBar.style.width = currentScore + '%';
            
            requestAnimationFrame(animateScore);
        } else {
            scoreElement.textContent = targetScore.toFixed(1) + '%';
            progressBar.style.width = targetScore + '%';
        }
    };
    
    setTimeout(() => {
        animateScore();
    }, 500);

    // Create confetti for excellent scores
    @if($attempt->percentage >= 90)
    function createConfetti() {
        const container = document.getElementById('confetti-container');
        const colors = ['#bf4a1a', '#d85a2a', '#FFD700', '#22c55e', '#3b82f6', '#ef4444'];
        
        for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'tt-confetti-piece';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.animationDelay = Math.random() * 3 + 's';
            confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
            container.appendChild(confetti);
        }
        
        setTimeout(() => {
            container.remove();
        }, 5000);
    }
    
    setTimeout(createConfetti, 1000);
    @endif
});
</script>
@endpush
