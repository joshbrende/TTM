<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\AssignmentSubmission;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function show(Course $course, Assignment $assignment)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You must enroll in this course first.');
        }

        $submission = $assignment->getUserSubmission(Auth::id());
        $isOverdue = $assignment->isOverdue();

        return view('assignments.show', compact('course', 'assignment', 'enrollment', 'submission', 'isOverdue'));
    }

    public function submit(Request $request, Course $course, Assignment $assignment)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You must enroll in this course first.');
        }

        // Check if already submitted
        $existingSubmission = $assignment->getUserSubmission(Auth::id());
        if ($existingSubmission) {
            return redirect()->route('assignments.show', [$course, $assignment])
                ->with('error', 'You have already submitted this assignment.');
        }

        $request->validate([
            'content' => 'required|string|min:10',
            'attachments.*' => 'file|max:' . ($assignment->max_file_size ?? 10) * 1024,
        ]);

        // Handle file uploads
        $attachments = [];
        if ($request->hasFile('attachments') && $assignment->allow_file_upload) {
            foreach ($request->file('attachments') as $file) {
                // Validate file type
                if ($assignment->allowed_file_types && 
                    !in_array($file->getClientOriginalExtension(), $assignment->allowed_file_types)) {
                    return back()->withErrors(['attachments' => 'Invalid file type.']);
                }

                $path = $file->store('assignments', 'public');
                $attachments[] = $path;
            }
        }

        // Create submission
        $submission = AssignmentSubmission::create([
            'user_id' => Auth::id(),
            'assignment_id' => $assignment->id,
            'course_id' => $course->id,
            'content' => $request->content,
            'attachments' => $attachments,
            'submitted_at' => now(),
            'status' => 'submitted',
            'max_points' => $assignment->max_points,
        ]);

        return redirect()->route('assignments.show', [$course, $assignment])
            ->with('success', 'Assignment submitted successfully!');
    }
}
