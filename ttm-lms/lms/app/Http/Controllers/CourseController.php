<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CourseCode;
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
        
        // Get all categories for filter
        $categories = \App\Models\CourseCategory::withCount('courses')
            ->having('courses_count', '>', 0)
            ->orderBy('name')
            ->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function show(Course $course)
    {
        $course->load('instructor', 'categories', 'units', 'quizzes', 'assignments', 'learningMaps', 'approvedReviews.user');
        
        $isEnrolled = false;
        $enrollment = null;
        $isFacilitator = false;
        
        if (Auth::check()) {
            $enrollment = Enrollment::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->first();
            $isEnrolled = $enrollment && $enrollment->isActive();
            $isFacilitator = $course->isFacilitator(Auth::user());
        }

        // Get course members (if enrolled or facilitator)
        $courseMembers = null;
        if ($isEnrolled || $isFacilitator) {
            $courseMembers = Enrollment::where('course_id', $course->id)
                ->where('status', 'active')
                ->with('user')
                ->latest('enrolled_at')
                ->take(20)
                ->get();
        }

        // Calculate average rating
        $averageRating = $course->approvedReviews()->avg('rating') ?? 0;
        $totalReviews = $course->approvedReviews()->count();

        return view('courses.show', compact(
            'course', 
            'isEnrolled', 
            'enrollment', 
            'isFacilitator',
            'courseMembers',
            'averageRating',
            'totalReviews'
        ));
    }

    public function verify(Course $course)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment && $existingEnrollment->isActive()) {
            return redirect()->route('courses.learn', $course)
                ->with('info', 'You are already enrolled in this course.');
        }

        return view('courses.verify', compact('course'));
    }

    public function verifyCode(Request $request, Course $course)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => 'required|string|max:20',
        ]);

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment && $existingEnrollment->isActive()) {
            return redirect()->route('courses.learn', $course)
                ->with('info', 'You are already enrolled in this course.');
        }

        // Find and verify code
        $code = strtoupper(trim($request->code));
        $courseCode = CourseCode::where('code', $code)
            ->where('course_id', $course->id)
            ->where('is_active', true)
            ->first();

        if (!$courseCode) {
            return redirect()->route('courses.verify', $course)
                ->with('error', 'Invalid verification code. Please check and try again.');
        }

        if ($courseCode->isUsed()) {
            return redirect()->route('courses.verify', $course)
                ->with('error', 'This verification code has already been used.');
        }

        // Mark code as used and create enrollment
        $courseCode->markAsUsed(Auth::id());

        $enrollment = Enrollment::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'status' => 'active',
            'enrolled_at' => now(),
        ]);

        $course->increment('enrollment_count');

        return redirect()->route('courses.learn', $course)
            ->with('success', 'Successfully enrolled in the course!');
    }

    public function enroll(Course $course)
    {
        // Redirect to verification page
        return redirect()->route('courses.verify', $course);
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
            $currentUnit = $course->units()->orderBy('order')->first();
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
