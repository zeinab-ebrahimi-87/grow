<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class SetUserSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            // اگر توی سشن تنظیمات هست، از اون استفاده کن
            if (Session::has('language')) {
                app()->setLocale(Session::get('language'));
            } else {
                // وگرنه از دیتابیس بخون
                $settings = auth()->user()->settings ?? [];
                $locale = $settings['language'] ?? 'fa';
                app()->setLocale($locale);
                Session::put('language', $locale);
            }

            if (Session::has('calendar')) {
                config(['app.calendar' => Session::get('calendar')]);
            } else {
                $settings = auth()->user()->settings ?? [];
                $calendar = $settings['calendar'] ?? 'jalali';
                config(['app.calendar' => $calendar]);
                Session::put('calendar', $calendar);
            }
        }

        return $next($request);
    }
}