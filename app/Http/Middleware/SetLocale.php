<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Check if locale is in URL segment
        if ($request->segment(1) && in_array($request->segment(1), config('app.locales'))) {
            app()->setLocale($request->segment(1));
            session(['locale' => $request->segment(1)]);
        }
        // Check if locale is in session
        elseif (session('locale')) {
            app()->setLocale(session('locale'));
        }
        // Check if locale is in cookie
        elseif ($request->cookie('locale')) {
            app()->setLocale($request->cookie('locale'));
            session(['locale' => $request->cookie('locale')]);
        }
        // Default to app locale from config
        else {
            $locale = config('app.fallback_locale', 'en');
            app()->setLocale($locale);
            session(['locale' => $locale]);
        }

        return $next($request);
    }
}
