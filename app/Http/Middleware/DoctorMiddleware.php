<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to access doctor area.');
        }
        
        if (Auth::user()->role !== 'doctor') {
            abort(403, 'Unauthorized access. Doctor only area.');
        }
        
        return $next($request);
    }
}