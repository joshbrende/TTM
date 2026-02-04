<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningMap extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'order',
        'icon',
        'learning_objectives',
        'prerequisites',
        'outcomes',
        'estimated_time',
        'is_active',
    ];

    protected $casts = [
        'learning_objectives' => 'array',
        'prerequisites' => 'array',
        'outcomes' => 'array',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
