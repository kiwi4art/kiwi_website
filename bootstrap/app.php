<?php

use App\Http\Middleware\CheckAuthonticated;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => CheckAuthonticated::class,
            'set.locale' => \App\Http\Middleware\SetLocale::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // إصلاح ERR_TOO_MANY_REDIRECTS عند تشغيل التطبيق خلف بروكسي (Nginx/Cloudflare)
        // يسمح لـ Laravel بقراءة X-Forwarded-Proto لمعرفة أن الطلب أصلاً عبر HTTPS
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // تم إزالة redirect()->back() - كان يسبب ERR_TOO_MANY_REDIRECTS
    })->create();
