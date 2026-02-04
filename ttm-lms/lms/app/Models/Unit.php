<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Unit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'content',
        'description',
        'order',
        'unit_type',
        'video_url',
        'audio_url',
        'document_url',
        'duration',
        'is_free',
        'is_draft',
        'prerequisite_unit_id',
    ];

    // Relationships
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function prerequisite(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'prerequisite_unit_id');
    }

    // Helper methods
    public function isCompletedByUser(int $userId): bool
    {
        // Check if user has completed this unit
        $enrollment = Enrollment::where('user_id', $userId)
            ->where('course_id', $this->course_id)
            ->first();

        if (!$enrollment) {
            return false;
        }

        $completedUnits = $enrollment->completed_units ?? [];
        return in_array($this->id, $completedUnits);
    }

    public function getNextUnit(): ?Unit
    {
        return $this->course->units()
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first();
    }

    public function getPreviousUnit(): ?Unit
    {
        return $this->course->units()
            ->where('order', '<', $this->order)
            ->orderBy('order', 'desc')
            ->first();
    }
}
