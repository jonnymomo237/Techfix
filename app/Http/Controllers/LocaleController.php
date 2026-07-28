<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function setLocale($locale, Request $request)
    {
        if (in_array($locale, config('app.locales'))) {
            app()->setLocale($locale);
            session(['locale' => $locale]);
            $request->cookies->set('locale', $locale, 60 * 24 * 365);
        }

        return $request->hasHeader('referer')
            ? redirect()->to($request->header('referer'))
            : redirect()->route('welcome');
    }
}
