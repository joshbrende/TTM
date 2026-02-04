<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'description',
        'instructions',
        'duration',
        'pass_percentage',
        'max_attempts',
        'randomize_questions',
        'show_results',
        'show_correct_answers',
        'total_points',
        'grading_type',
        'assessment_type',
    ];

    // Relationships
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        $query = $this->hasMany(Question::class)->orderBy('order');
        
        if ($this->randomize_questions) {
            $query->inRandomOrder();
        }
        
        return $query;
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    // Helper methods
    public function getUserAttempts(int $userId): HasMany
    {
        return $this->attempts()->where('user_id', $userId);
    }

    public function canAttempt(int $userId): bool
    {
        $attemptCount = $this->getUserAttempts($userId)->count();
        return $attemptCount < $this->max_attempts;
    }

    public function getBestAttempt(int $userId): ?QuizAttempt
    {
        return $this->getUserAttempts($userId)
            ->orderBy('percentage', 'desc')
            ->first();
    }
}
