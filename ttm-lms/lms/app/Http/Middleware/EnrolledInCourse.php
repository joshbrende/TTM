<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enrollment;
use Symfony\Component\HttpFoundation\Response;

class EnrolledInCourse
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $courseId = $request->route('course')?->id ?? $request->route('courseId');
        
        if (!$courseId) {
            abort(404);
        }

        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $courseId)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $courseId)
                ->with('error', 'You must enroll in this course to access this content.');
        }

        return $next($request);
    }
}
