<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPosition
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$positions)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        // ✅ Allow multiple positions (e.g., admin, supervisor)
        if (!in_array($user->position, $positions)) {
            return abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
