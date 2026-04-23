<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class AdminMiddleware
{
public function handle($request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            Log::info('AdminMiddleware: User not authenticated');
            return redirect('/login')->with('error', 'Please login first.');
        }
        
        $user = Auth::user();
        Log::info('AdminMiddleware: User role is: ' . $user->role);
        
        if ($user->role === 'admin') {
            Log::info('AdminMiddleware: Access granted to admin route');
            return $next($request);
        }
        
        // Non-admin user trying to access admin route
        Log::warning('AdminMiddleware: Non-admin user blocked from admin route', [
            'user_id' => $user->id,
            'role' => $user->role
        ]);
        
        return redirect('/admin.home')->with('error', 'Unauthorized access.');
    }
}
