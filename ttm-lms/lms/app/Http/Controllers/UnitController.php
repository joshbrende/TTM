<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitController extends Controller
{
    public function show(Course $course, Unit $unit)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'You must enroll in this course first.');
        }

        // Check if prerequisite unit is completed
        if ($unit->prerequisite_unit_id) {
            $prerequisiteCompleted = $enrollment->completed_units 
                ? in_array($unit->prerequisite_unit_id, $enrollment->completed_units)
                : false;

            if (!$prerequisiteCompleted) {
                return redirect()->route('courses.learn', $course)
                    ->with('error', 'Please complete the prerequisite unit first.');
            }
        }

        $course->load('units', 'quizzes', 'assignments');
        $unit->load('course', 'prerequisite');
        $nextUnit = $unit->getNextUnit();
        $previousUnit = $unit->getPreviousUnit();

        return view('units.show', compact('course', 'unit', 'enrollment', 'nextUnit', 'previousUnit'));
    }

    public function complete(Course $course, Unit $unit)
    {
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('courses.learn', $course)
                ->with('error', 'Enrollment not found.');
        }

        $enrollment->markUnitComplete($unit->id);
        $enrollment->refresh();

        $nextUnit = $unit->getNextUnit();
        $isCourseComplete = $enrollment->progress_percentage >= 100;

        if ($isCourseComplete) {
            return redirect()->route('courses.learn', $course)
                ->with('success', 'Congratulations! You have completed the course.');
        }

        if ($nextUnit) {
            return redirect()->route('units.show', [$course, $nextUnit])
                ->with('success', 'Unit marked as complete! Continue to the next unit.');
        }

        return redirect()->route('courses.learn', $course)
            ->with('success', 'Unit marked as complete!');
    }
}
