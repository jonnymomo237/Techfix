<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TechnicianMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isTechnician()) {
            abort(403, 'Access denied. Technicians only.');
        }
        return $next($request);
    }
}
