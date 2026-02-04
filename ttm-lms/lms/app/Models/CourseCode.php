<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseCode extends Model
{
    protected $fillable = [
        'course_id',
        'code',
        'created_by',
        'used_by',
        'used_at',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'used_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by');
    }

    // Helper methods
    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }

    public function markAsUsed(int $userId): void
    {
        $this->update([
            'used_by' => $userId,
            'used_at' => now(),
        ]);
    }

    // Generate a unique code
    public static function generateCode(): string
    {
        do {
        $code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
    } while (self::where('code', $code)->exists());

        return $code;
    }
}
