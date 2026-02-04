<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function show(Course $course, Quiz $quiz)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You must enroll in this course first.');
        }

        $quiz->load('questions', 'course');
        
        // Get user's attempts
        $attempts = $quiz->getUserAttempts(Auth::id())->get();
        $bestAttempt = $quiz->getBestAttempt(Auth::id());
        $canAttempt = $quiz->canAttempt(Auth::id());

        return view('quizzes.show', compact('course', 'quiz', 'enrollment', 'attempts', 'bestAttempt', 'canAttempt'));
    }

    public function start(Course $course, Quiz $quiz)
    {
        if (!$quiz->canAttempt(Auth::id())) {
            return redirect()->route('quizzes.show', [$course, $quiz])
                ->with('error', 'You have reached the maximum number of attempts.');
        }

        // Get next attempt number
        $attemptNumber = $quiz->getUserAttempts(Auth::id())->count() + 1;

        // Create new attempt
        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'course_id' => $course->id,
            'attempt_number' => $attemptNumber,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        // Load questions (randomized if needed)
        $questions = $quiz->questions()->get();

        return view('quizzes.take', compact('course', 'quiz', 'attempt', 'questions'));
    }

    public function submit(Request $request, Course $course, Quiz $quiz)
    {
        $attempt = QuizAttempt::where('id', $request->attempt_id)
            ->where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->firstOrFail();

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('quizzes.results', [$course, $quiz, $attempt])
                ->with('error', 'This quiz attempt has already been submitted.');
        }

        // Calculate time taken
        $timeTaken = now()->diffInSeconds($attempt->started_at);

        // Get answers from request
        $answers = $request->except(['_token', 'attempt_id']);
        
        // Calculate score
        $attempt->answers = $answers;
        $attempt->time_taken = $timeTaken;
        $attempt->completed_at = now();
        $attempt->calculateScore();
        $attempt->save();

        // Mark quiz as complete in enrollment
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();
        
        if ($enrollment && $attempt->isPassed()) {
            $enrollment->markQuizComplete($quiz->id);
        }

        return redirect()->route('quizzes.results', [$course, $quiz, $attempt])
            ->with('success', 'Quiz submitted successfully!');
    }

    public function results(Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        $quiz->load('questions');
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        return view('quizzes.results', compact('course', 'quiz', 'attempt', 'enrollment'));
    }
}
