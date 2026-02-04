<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'question',
        'type',
        'options',
        'correct_answers',
        'points',
        'order',
        'explanation',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
    ];

    // Relationships
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    // Helper methods
    public function isCorrect($userAnswer): bool
    {
        if ($this->type === 'multiple_choice') {
            return in_array($userAnswer, $this->correct_answers ?? []);
        }

        if ($this->type === 'true_false') {
            return $userAnswer === ($this->correct_answers[0] ?? null);
        }

        if ($this->type === 'short_answer') {
            $correctAnswers = array_map('strtolower', $this->correct_answers ?? []);
            return in_array(strtolower(trim($userAnswer)), $correctAnswers);
        }

        // Essay questions need manual grading
        return false;
    }
}
