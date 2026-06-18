<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware لتشخيص مشكلة ERR_TOO_MANY_REDIRECTS
 * يُستخدم مؤقتاً للتشخيص فقط - احذفه بعد حل المشكلة
 */
class RedirectDiagnostics
{
    public function handle(Request $request, Closure $next): Response
    {
        $logData = [
            'path' => $request->path(),
            'url' => $request->url(),
            'fullUrl' => $request->fullUrl(),
            'scheme' => $request->getScheme(),
            'secure' => $request->secure(),
            'host' => $request->getHost(),
            'port' => $request->getPort(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'X-Forwarded-Proto' => $request->header('X-Forwarded-Proto'),
            'X-Forwarded-Host' => $request->header('X-Forwarded-Host'),
            'X-Forwarded-Port' => $request->header('X-Forwarded-Port'),
            'X-Forwarded-For' => $request->header('X-Forwarded-For'),
            'APP_URL' => config('app.url'),
            'SESSION_SECURE_COOKIE' => config('session.secure'),
        ];

        Log::channel('single')->info('REDIRECT_DIAGNOSTICS', $logData);

        return $next($request);
    }
}
