<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Admin panel: Arabic unless the user picked English, and never indexed. */
class AdminPanelLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale');
        app()->setLocale(in_array($locale, ['ar', 'en'], true) ? $locale : 'ar');

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
