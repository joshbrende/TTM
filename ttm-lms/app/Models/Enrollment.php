<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'status',
        'enrolled_at',
        'completed_at',
        'expires_at',
        'progress_percentage',
        'completed_units',
        'completed_quizzes',
        'completed_assignments',
        'amount_paid',
        'payment_method',
        'transaction_id',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
        'completed_units' => 'array',
        'completed_quizzes' => 'array',
        'completed_assignments' => 'array',
        'amount_paid' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    // Helper methods
    public function markUnitComplete(int $unitId): void
    {
        $completed = $this->completed_units ?? [];
        if (!in_array($unitId, $completed)) {
            $completed[] = $unitId;
            $this->completed_units = $completed;
            $this->updateProgress();
            $this->save();
        }
    }

    public function markQuizComplete(int $quizId): void
    {
        $completed = $this->completed_quizzes ?? [];
        if (!in_array($quizId, $completed)) {
            $completed[] = $quizId;
            $this->completed_quizzes = $completed;
            $this->updateProgress();
            $this->save();
        }
    }

    public function markAssignmentComplete(int $assignmentId): void
    {
        $completed = $this->completed_assignments ?? [];
        if (!in_array($assignmentId, $completed)) {
            $completed[] = $assignmentId;
            $this->completed_assignments = $completed;
            $this->updateProgress();
            $this->save();
        }
    }

    public function updateProgress(): void
    {
        $course = $this->course;
        $totalItems = $course->units()->count() + 
                     $course->quizzes()->count() + 
                     $course->assignments()->count();

        if ($totalItems === 0) {
            $this->progress_percentage = 0;
            return;
        }

        $completedItems = count($this->completed_units ?? []) +
                          count($this->completed_quizzes ?? []) +
                          count($this->completed_assignments ?? []);

        $this->progress_percentage = (int) round(($completedItems / $totalItems) * 100);

        // Mark as completed if 100%
        if ($this->progress_percentage >= 100 && $this->status !== 'completed') {
            $this->status = 'completed';
            $this->completed_at = now();
        }
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && !$this->isExpired();
    }
}
