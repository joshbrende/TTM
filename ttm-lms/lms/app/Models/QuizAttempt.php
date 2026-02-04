<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'course_id',
        'attempt_number',
        'started_at',
        'completed_at',
        'time_taken',
        'answers',
        'score',
        'total_points',
        'percentage',
        'status',
        'grading_status',
        'instructor_feedback',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'answers' => 'array',
        'percentage' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // Helper methods
    public function calculateScore(): void
    {
        $quiz = $this->quiz;
        $questions = $quiz->questions;
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questions as $question) {
            $totalPoints += $question->points;
            $userAnswer = $this->answers[$question->id] ?? null;

            if ($userAnswer && $question->isCorrect($userAnswer)) {
                $earnedPoints += $question->points;
            }
        }

        $this->score = $earnedPoints;
        $this->total_points = $totalPoints;
        $this->percentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
        $this->status = $this->percentage >= $quiz->pass_percentage ? 'passed' : 'failed';
        $this->grading_status = $quiz->grading_type === 'auto' ? 'graded' : 'pending';
    }

    public function isPassed(): bool
    {
        return $this->status === 'passed';
    }
}
