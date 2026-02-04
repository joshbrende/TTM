<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitController extends Controller
{
    public function index(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $units = $course->units()->orderBy('order')->get();
        return view('instructor.units.index', compact('course', 'units'));
    }

    public function create(Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        return view('instructor.units.create', compact('course'));
    }

    public function store(Request $request, Course $course)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:units',
            'content' => 'nullable|string',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'unit_type' => 'required|in:text,video,audio,document,assignment,quiz',
            'video_url' => 'nullable|url',
            'audio_url' => 'nullable|url',
            'document_url' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
        ]);

        $validated['course_id'] = $course->id;
        Unit::create($validated);

        return redirect()->route('instructor.courses.units.index', $course)
            ->with('success', 'Unit created successfully!');
    }

    public function edit(Course $course, Unit $unit)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        return view('instructor.units.edit', compact('course', 'unit'));
    }

    public function update(Request $request, Course $course, Unit $unit)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:units,slug,' . $unit->id,
            'content' => 'nullable|string',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'unit_type' => 'required|in:text,video,audio,document,assignment,quiz',
            'video_url' => 'nullable|url',
            'audio_url' => 'nullable|url',
            'document_url' => 'nullable|string',
            'duration' => 'nullable|integer|min:1',
        ]);

        $unit->update($validated);

        return redirect()->route('instructor.courses.units.index', $course)
            ->with('success', 'Unit updated successfully!');
    }

    public function destroy(Course $course, Unit $unit)
    {
        if (!$course->isFacilitator(Auth::user())) {
            abort(403, 'You do not have access to this course.');
        }
        $unit->delete();
        return redirect()->route('instructor.courses.units.index', $course)
            ->with('success', 'Unit deleted successfully!');
    }
}
