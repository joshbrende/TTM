<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('instructor', 'categories')
            ->where('status', 'published');

        // Filter by category
        if ($request->has('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Search
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $courses = $query->latest()->paginate(12);

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load('instructor', 'categories', 'units', 'quizzes', 'assignments');
        
        $isEnrolled = false;
        $enrollment = null;
        
        if (Auth::check()) {
            $enrollment = Enrollment::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->first();
            $isEnrolled = $enrollment && $enrollment->isActive();
        }

        return view('courses.show', compact('course', 'isEnrolled', 'enrollment'));
    }

    public function enroll(Course $course)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('courses.show', $course)
                ->with('info', 'You are already enrolled in this course.');
        }

        // Check if course is free or paid
        if ($course->isFree()) {
            // Free enrollment
            $enrollment = Enrollment::create([
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'status' => 'active',
                'enrolled_at' => now(),
            ]);

            $course->increment('enrollment_count');

            return redirect()->route('courses.learn', $course)
                ->with('success', 'Successfully enrolled in the course!');
        } else {
            // Paid course - redirect to payment
            return redirect()->route('courses.checkout', $course);
        }
    }

    public function learn(Course $course)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You must enroll in this course first.');
        }

        $course->load('units', 'quizzes', 'assignments');
        
        // Get first unit if no progress
        $currentUnit = null;
        if ($enrollment->progress_percentage === 0) {
            $currentUnit = $course->units()->first();
        } else {
            // Find next incomplete unit
            $completedUnits = $enrollment->completed_units ?? [];
            $currentUnit = $course->units()
                ->whereNotIn('id', $completedUnits)
                ->orderBy('order')
                ->first();
        }

        return view('courses.learn', compact('course', 'enrollment', 'currentUnit'));
    }
}
