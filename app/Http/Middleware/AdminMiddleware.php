<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // For simplicity, we'll check for a specific user email.
        // In a real-world app, you'd use a role/permission system (e.g., Spatie's)
        if (!Auth::check() || Auth::user()->email !== 'admin@golocal.com') {
            // You can redirect them to the home page or show a 403 forbidden error
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
