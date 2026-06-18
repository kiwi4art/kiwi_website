<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthonticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!userCheck()) {
            return response()->view('admin.login', ['error' => 'Please login first']);
        }
        return $next($request);
    }
}
