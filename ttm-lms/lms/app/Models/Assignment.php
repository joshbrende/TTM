<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'description',
        'instructions',
        'duration',
        'due_date',
        'max_points',
        'allow_file_upload',
        'allowed_file_types',
        'max_file_size',
        'assessment_type',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'allowed_file_types' => 'array',
        'allow_file_upload' => 'boolean',
    ];

    // Relationships
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    // Helper methods
    public function getUserSubmission(int $userId): ?AssignmentSubmission
    {
        return $this->submissions()
            ->where('user_id', $userId)
            ->first();
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast();
    }

    public function isSubmittedByUser(int $userId): bool
    {
        return $this->getUserSubmission($userId) !== null;
    }
}
