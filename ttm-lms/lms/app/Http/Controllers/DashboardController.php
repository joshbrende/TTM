<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\Assignment;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect based on role
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.index');
        } elseif ($user->hasRole('instructor')) {
            return redirect()->route('facilitator.dashboard');
        }
        // Continue with student dashboard

        // Get all enrollments for the user
        $enrollments = Enrollment::where('user_id', $user->id)
            ->with(['course.instructor', 'course.units', 'course.quizzes', 'course.assignments'])
            ->orderBy('enrolled_at', 'desc')
            ->get();

        // Calculate statistics
        $totalCourses = $enrollments->count();
        $completedCourses = $enrollments->where('status', 'completed')->count();
        $inProgressCourses = $enrollments->where('status', 'active')->count();
        $averageProgress = $enrollments->avg('progress_percentage') ?? 0;

        // Get active enrollments (for dashboard display)
        $activeEnrollments = $enrollments->where('status', 'active')->take(6);

        // Get recently completed courses
        $recentlyCompleted = $enrollments->where('status', 'completed')
            ->sortByDesc('completed_at')
            ->take(3);

        // Get upcoming assignments (not completed, with due dates)
        $upcomingAssignments = collect();
        foreach ($enrollments as $enrollment) {
            $courseAssignments = $enrollment->course->assignments()
                ->whereNotIn('id', $enrollment->completed_assignments ?? [])
                ->whereNotNull('due_date')
                ->where('due_date', '>=', now())
                ->orderBy('due_date', 'asc')
                ->get();
            
            foreach ($courseAssignments as $assignment) {
                $upcomingAssignments->push([
                    'assignment' => $assignment,
                    'course' => $enrollment->course,
                    'enrollment' => $enrollment,
                ]);
            }
        }
        $upcomingAssignments = $upcomingAssignments->sortBy(function ($item) {
            return $item['assignment']->due_date;
        })->take(5);

        // Get upcoming quizzes (not completed)
        $upcomingQuizzes = collect();
        foreach ($enrollments as $enrollment) {
            $courseQuizzes = $enrollment->course->quizzes()
                ->whereNotIn('id', $enrollment->completed_quizzes ?? [])
                ->get();
            
            foreach ($courseQuizzes as $quiz) {
                $upcomingQuizzes->push([
                    'quiz' => $quiz,
                    'course' => $enrollment->course,
                    'enrollment' => $enrollment,
                ]);
            }
        }
        $upcomingQuizzes = $upcomingQuizzes->take(5);

        // Get certificates
        $certificates = Certificate::where('user_id', $user->id)
            ->with('course')
            ->orderBy('issued_at', 'desc')
            ->get();

        // Get recent activity (simplified - could be enhanced with activity log)
        $recentActivity = collect();
        
        // Add recent enrollments
        foreach ($enrollments->take(5) as $enrollment) {
            $recentActivity->push([
                'type' => 'enrollment',
                'title' => 'Enrolled in ' . $enrollment->course->title,
                'date' => $enrollment->enrolled_at,
                'course' => $enrollment->course,
            ]);
        }

        // Sort by date
        $recentActivity = $recentActivity->sortByDesc('date')->take(10);

        return view('dashboard', compact(
            'enrollments',
            'activeEnrollments',
            'recentlyCompleted',
            'upcomingAssignments',
            'upcomingQuizzes',
            'certificates',
            'recentActivity',
            'totalCourses',
            'completedCourses',
            'inProgressCourses',
            'averageProgress'
        ));
    }
}
