<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsInstructor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user has instructor role
        if (!Auth::user()->hasRole('instructor') && !Auth::user()->hasRole('admin')) {
            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}
