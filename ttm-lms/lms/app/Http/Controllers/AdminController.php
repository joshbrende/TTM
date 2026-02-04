<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        // Middleware is now handled in routes
    }

    public function index()
    {
        // Check admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $courses = Course::withCount('codes')->latest()->get();
        $totalCodes = CourseCode::count();
        $usedCodes = CourseCode::whereNotNull('used_at')->count();
        $activeCodes = CourseCode::where('is_active', true)->whereNull('used_at')->count();

        return view('admin.index', compact('courses', 'totalCodes', 'usedCodes', 'activeCodes'));
    }

    public function codes(Course $course)
    {
        // Check admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $codes = CourseCode::where('course_id', $course->id)
            ->with(['creator', 'user'])
            ->latest()
            ->paginate(20);

        // Get statistics
        $totalCodes = $codes->total();
        $activeCodes = CourseCode::where('course_id', $course->id)
            ->where('is_active', true)
            ->whereNull('used_at')
            ->count();
        $usedCodes = CourseCode::where('course_id', $course->id)
            ->whereNotNull('used_at')
            ->count();
        $inactiveCodes = CourseCode::where('course_id', $course->id)
            ->where('is_active', false)
            ->whereNull('used_at')
            ->count();

        return view('admin.codes', compact('course', 'codes', 'totalCodes', 'activeCodes', 'usedCodes', 'inactiveCodes'));
    }

    public function generateCodes(Request $request, Course $course)
    {
        // Check admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $codes = [];
        for ($i = 0; $i < $request->quantity; $i++) {
            $code = CourseCode::create([
                'course_id' => $course->id,
                'code' => CourseCode::generateCode(),
                'created_by' => Auth::id(),
                'notes' => $request->notes,
                'is_active' => true,
            ]);
            $codes[] = $code;
        }

        return redirect()->route('admin.codes', $course)
            ->with('success', "Successfully generated {$request->quantity} verification code(s).");
    }

    public function toggleCode(CourseCode $code)
    {
        // Check admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $code->update([
            'is_active' => !$code->is_active,
        ]);

        return back()->with('success', 'Code status updated successfully.');
    }

    public function deleteCode(CourseCode $code)
    {
        // Check admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        if ($code->isUsed()) {
            return back()->with('error', 'Cannot delete a code that has already been used.');
        }

        $code->delete();

        return back()->with('success', 'Code deleted successfully.');
    }

    public function exportCodes(Course $course)
    {
        // Check admin role
        if (!Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $codes = CourseCode::where('course_id', $course->id)
            ->where('is_active', true)
            ->whereNull('used_at')
            ->get();

        $filename = 'course-codes-' . $course->slug . '-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($codes, $course) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Course', 'Code', 'Status', 'Created At']);
            
            foreach ($codes as $code) {
                fputcsv($file, [
                    $course->title,
                    $code->code,
                    $code->isUsed() ? 'Used' : 'Active',
                    $code->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
