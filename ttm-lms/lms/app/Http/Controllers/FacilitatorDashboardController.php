<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\AssignmentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FacilitatorDashboardController extends Controller
{
    public function __construct()
    {
        // Middleware is now handled in routes
    }

    public function index()
    {
        // Check instructor/admin role
        if (!Auth::user()->hasRole('instructor') && !Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized access.');
        }

        $facilitator = Auth::user();
        
        // Get all courses where user is instructor OR facilitator
        $instructorCourseIds = Course::where('instructor_id', $facilitator->id)->pluck('id');
        $facilitatorCourseIds = $facilitator->facilitatedCourses()->pluck('courses.id');
        $allCourseIds = $instructorCourseIds->merge($facilitatorCourseIds)->unique();
        
        $courses = Course::whereIn('id', $allCourseIds)
            ->withCount(['enrollments', 'units', 'quizzes', 'assignments'])
            ->latest()
            ->get();

        // Calculate overall statistics
        $totalCourses = $courses->count();
        $publishedCourses = $courses->where('status', 'published')->count();
        $totalEnrollments = Enrollment::whereIn('course_id', $courses->pluck('id'))->count();
        $activeEnrollments = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->where('status', 'active')
            ->count();
        $completedEnrollments = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->where('status', 'completed')
            ->count();
        
        // Calculate average completion rate
        $completionRate = $totalEnrollments > 0 
            ? round(($completedEnrollments / $totalEnrollments) * 100, 1) 
            : 0;

        // Get recent enrollments (last 10)
        $recentEnrollments = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->with(['user', 'course'])
            ->latest('enrolled_at')
            ->take(10)
            ->get();

        // Get pending assignments for grading
        $pendingAssignments = AssignmentSubmission::whereIn('course_id', $courses->pluck('id'))
            ->where('status', 'submitted')
            ->whereNull('graded_at')
            ->with(['user', 'assignment', 'course'])
            ->latest('submitted_at')
            ->take(10)
            ->get();

        // Get pending quiz attempts for grading (if manual grading is required)
        $pendingQuizAttempts = QuizAttempt::whereIn('course_id', $courses->pluck('id'))
            ->where('status', 'completed')
            ->where('grading_status', 'pending')
            ->with(['user', 'quiz', 'course'])
            ->latest('completed_at')
            ->take(10)
            ->get();

        // Get student progress data for all courses
        $studentProgress = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->with(['user', 'course'])
            ->select('course_id', DB::raw('AVG(progress_percentage) as avg_progress'), DB::raw('COUNT(*) as total_students'))
            ->groupBy('course_id')
            ->get();

        // Get course performance metrics
        $coursePerformance = [];
        foreach ($courses as $course) {
            $enrollments = Enrollment::where('course_id', $course->id)->get();
            $avgProgress = $enrollments->avg('progress_percentage') ?? 0;
            $completionCount = $enrollments->where('status', 'completed')->count();
            
            $coursePerformance[$course->id] = [
                'avg_progress' => round($avgProgress, 1),
                'completion_count' => $completionCount,
                'total_students' => $enrollments->count(),
            ];
        }

        // Get recent activity (last 30 days)
        $recentActivity = collect();
        
        // Recent enrollments
        $recentEnrollmentsActivity = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->where('enrolled_at', '>=', now()->subDays(30))
            ->with(['user', 'course'])
            ->get()
            ->map(function ($enrollment) {
                return [
                    'type' => 'enrollment',
                    'message' => $enrollment->user->name . ' enrolled in ' . $enrollment->course->title,
                    'time' => $enrollment->enrolled_at,
                    'user' => $enrollment->user,
                ];
            });

        // Recent submissions
        $recentSubmissionsActivity = AssignmentSubmission::whereIn('course_id', $courses->pluck('id'))
            ->where('submitted_at', '>=', now()->subDays(30))
            ->with(['user', 'assignment', 'course'])
            ->get()
            ->map(function ($submission) {
                return [
                    'type' => 'submission',
                    'message' => $submission->user->name . ' submitted ' . $submission->assignment->title,
                    'time' => $submission->submitted_at,
                    'user' => $submission->user,
                ];
            });

        // Recent completions
        $recentCompletionsActivity = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->where('completed_at', '>=', now()->subDays(30))
            ->whereNotNull('completed_at')
            ->with(['user', 'course'])
            ->get()
            ->map(function ($enrollment) {
                return [
                    'type' => 'completion',
                    'message' => $enrollment->user->name . ' completed ' . $enrollment->course->title,
                    'time' => $enrollment->completed_at,
                    'user' => $enrollment->user,
                ];
            });

        $recentActivity = $recentEnrollmentsActivity
            ->concat($recentSubmissionsActivity)
            ->concat($recentCompletionsActivity)
            ->sortByDesc('time')
            ->take(15);

        // Calculate total revenue (if courses are paid)
        $totalRevenue = Enrollment::whereIn('course_id', $courses->pluck('id'))
            ->whereNotNull('amount_paid')
            ->sum('amount_paid');

        return view('facilitator.dashboard', compact(
            'courses',
            'totalCourses',
            'publishedCourses',
            'totalEnrollments',
            'activeEnrollments',
            'completedEnrollments',
            'completionRate',
            'recentEnrollments',
            'pendingAssignments',
            'pendingQuizAttempts',
            'studentProgress',
            'coursePerformance',
            'recentActivity',
            'totalRevenue'
        ));
    }
}
