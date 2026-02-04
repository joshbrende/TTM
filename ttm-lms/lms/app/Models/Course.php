<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'instructions',
        'learning_guidelines',
        'assessment_guide',
        'instructor_id',
        'featured_image',
        'video_preview',
        'status',
        'access',
        'price',
        'duration',
        'max_students',
        'curriculum',
        'prerequisites',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'enrollment_count',
        'rating',
        'rating_count',
    ];

    protected $casts = [
        'curriculum' => 'array',
        'prerequisites' => 'array',
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    // Relationships
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class)->orderBy('order');
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(CourseCategory::class, 'course_category_pivot', 'course_id', 'category_id');
    }

    public function codes(): HasMany
    {
        return $this->hasMany(CourseCode::class);
    }

    public function learningMaps(): HasMany
    {
        return $this->hasMany(LearningMap::class)->orderBy('order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(CourseReview::class)->where('is_approved', true);
    }

    public function facilitators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_facilitators', 'course_id', 'user_id')
            ->withTimestamps();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot('status', 'enrolled_at', 'completed_at', 'progress_percentage')
            ->withTimestamps();
    }

    // Helper methods
    public function isEnrolled(User $user): bool
    {
        return $this->enrollments()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();
    }

    public function getProgressForUser(User $user): int
    {
        $enrollment = $this->enrollments()
            ->where('user_id', $user->id)
            ->first();

        return $enrollment ? $enrollment->progress_percentage : 0;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isFree(): bool
    {
        return $this->access === 'free';
    }

    /**
     * Check if a user is a facilitator of this course
     */
    public function isFacilitator(User $user): bool
    {
        return $this->instructor_id === $user->id || 
               $this->facilitators()->where('user_id', $user->id)->exists();
    }

    /**
     * Get all facilitators including the main instructor
     */
    public function getAllFacilitators()
    {
        $facilitators = $this->facilitators;
        if ($this->instructor && !$facilitators->contains('id', $this->instructor_id)) {
            $facilitators->prepend($this->instructor);
        }
        return $facilitators;
    }
}
