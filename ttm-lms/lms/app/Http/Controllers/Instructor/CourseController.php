<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        // Get courses where user is instructor OR facilitator
        $instructorCourseIds = Course::where('instructor_id', Auth::id())->pluck('id');
        $facilitatorCourseIds = Auth::user()->facilitatedCourses()->pluck('courses.id');
        $allCourseIds = $instructorCourseIds->merge($facilitatorCourseIds)->unique();
        
        $courses = Course::whereIn('id', $allCourseIds)
            ->latest()
            ->paginate(10);

        return view('instructor.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('instructor.courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published,archived',
            'access' => 'required|in:free,paid,subscription',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|integer|min:1',
        ]);

        $validated['instructor_id'] = Auth::id();

        $course = Course::create($validated);

        return redirect()->route('instructor.courses.show', $course)
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }

        $course->load('units', 'quizzes', 'assignments', 'enrollments', 'facilitators');

        return view('instructor.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        // Only main instructor can edit course details
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Only the main instructor can edit course details.');
        }

        $course->load('facilitators');
        $allInstructors = \App\Models\User::whereHas('roles', function($q) {
            $q->whereIn('name', ['instructor', 'admin']);
        })->get();

        return view('instructor.courses.edit', compact('course', 'allInstructors'));
    }

    public function update(Request $request, Course $course)
    {
        // Only main instructor can update course details
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Only the main instructor can update course details.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug,' . $course->id,
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published,archived',
            'access' => 'required|in:free,paid,subscription',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|integer|min:1',
            'facilitator_ids' => 'nullable|array',
            'facilitator_ids.*' => 'exists:users,id',
        ]);

        $course->update($validated);

        // Sync facilitators (excluding the main instructor)
        if ($request->has('facilitator_ids')) {
            $facilitatorIds = array_filter($request->facilitator_ids, function($id) use ($course) {
                return $id != $course->instructor_id; // Don't add main instructor as facilitator
            });
            $course->facilitators()->sync($facilitatorIds);
        } else {
            $course->facilitators()->sync([]);
        }

        return redirect()->route('instructor.courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        // Only main instructor can delete course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Only the main instructor can delete the course.');
        }

        $course->delete();

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
