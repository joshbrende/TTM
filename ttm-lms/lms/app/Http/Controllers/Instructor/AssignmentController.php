<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $assignments = $course->assignments()->latest()->get();
        return view('instructor.assignments.index', compact('course', 'assignments'));
    }

    public function create(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        return view('instructor.assignments.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:assignments',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
            'due_date' => 'nullable|date',
            'max_points' => 'required|integer|min:1',
            'allow_file_upload' => 'boolean',
            'allowed_file_types' => 'nullable|array',
            'max_file_size' => 'nullable|integer|min:1',
        ]);

        $validated['course_id'] = $course->id;
        Assignment::create($validated);

        return redirect()->route('instructor.courses.assignments.index', $course)
            ->with('success', 'Assignment created successfully!');
    }

    public function show(Course $course, Assignment $assignment)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $submissions = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->with('user')
            ->latest()
            ->get();

        return view('instructor.assignments.show', compact('course', 'assignment', 'submissions'));
    }

    public function grade(Request $request, Course $course, Assignment $assignment, AssignmentSubmission $submission)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:' . $submission->max_points,
            'instructor_feedback' => 'nullable|string',
        ]);

        $submission->update([
            'score' => $validated['score'],
            'instructor_feedback' => $validated['instructor_feedback'] ?? null,
            'status' => 'graded',
            'graded_at' => now(),
            'graded_by' => auth()->id(),
        ]);

        return redirect()->route('instructor.courses.assignments.show', [$course, $assignment])
            ->with('success', 'Assignment graded successfully!');
    }
}
