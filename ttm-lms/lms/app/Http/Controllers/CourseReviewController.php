<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseReviewController extends Controller
{
    public function store(Request $request, Course $course)
    {
        // Check if user is enrolled
        $enrollment = \App\Models\Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->first();

        if (!$enrollment) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You must be enrolled in this course to write a review.');
        }

        // Check if user already reviewed
        $existingReview = CourseReview::where('course_id', $course->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReview) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You have already reviewed this course.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:2000',
        ]);

        // Auto-approve reviews (or set to false for moderation)
        $review = CourseReview::create([
            'course_id' => $course->id,
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'is_approved' => true, // Set to false if you want moderation
        ]);

        // Update course rating
        $this->updateCourseRating($course);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Thank you for your review!');
    }

    private function updateCourseRating(Course $course): void
    {
        $approvedReviews = CourseReview::where('course_id', $course->id)
            ->where('is_approved', true)
            ->get();

        if ($approvedReviews->count() > 0) {
            $averageRating = $approvedReviews->avg('rating');
            $course->update([
                'rating' => round($averageRating, 2),
                'rating_count' => $approvedReviews->count(),
            ]);
        }
    }
}
