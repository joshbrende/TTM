<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assignment_id',
        'course_id',
        'content',
        'attachments',
        'submitted_at',
        'score',
        'max_points',
        'status',
        'instructor_feedback',
        'graded_at',
        'graded_by',
    ];

    protected $casts = [
        'attachments' => 'array',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function grader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    // Helper methods
    public function isGraded(): bool
    {
        return $this->status === 'graded' && $this->score !== null;
    }

    public function getPercentage(): float
    {
        if ($this->max_points === 0) {
            return 0;
        }
        return ($this->score ?? 0) / $this->max_points * 100;
    }
}
