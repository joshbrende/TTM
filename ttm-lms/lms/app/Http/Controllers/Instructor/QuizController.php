<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $quizzes = $course->quizzes()->latest()->get();
        return view('instructor.quizzes.index', compact('course', 'quizzes'));
    }

    public function create(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        return view('instructor.quizzes.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:quizzes',
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
            'pass_percentage' => 'required|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:1',
            'randomize_questions' => 'boolean',
            'show_results' => 'boolean',
            'show_correct_answers' => 'boolean',
            'total_points' => 'required|integer|min:1',
            'grading_type' => 'required|in:auto,manual',
        ]);

        $validated['course_id'] = $course->id;
        Quiz::create($validated);

        return redirect()->route('instructor.courses.quizzes.index', $course)
            ->with('success', 'Quiz created successfully!');
    }

    public function edit(Course $course, Quiz $quiz)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        return view('instructor.quizzes.edit', compact('course', 'quiz'));
    }

    public function update(Request $request, Course $course, Quiz $quiz)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:quizzes,slug,' . $quiz->id,
            'description' => 'nullable|string',
            'instructions' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
            'pass_percentage' => 'required|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:1',
            'randomize_questions' => 'boolean',
            'show_results' => 'boolean',
            'show_correct_answers' => 'boolean',
            'total_points' => 'required|integer|min:1',
            'grading_type' => 'required|in:auto,manual',
        ]);

        $quiz->update($validated);

        return redirect()->route('instructor.courses.quizzes.index', $course)
            ->with('success', 'Quiz updated successfully!');
    }

    public function destroy(Course $course, Quiz $quiz)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $quiz->delete();
        return redirect()->route('instructor.courses.quizzes.index', $course)
            ->with('success', 'Quiz deleted successfully!');
    }
}
