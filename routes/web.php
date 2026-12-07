<?php

use App\Http\Controllers\SubscriberController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('index');
// });

// مسار تشخيصي لمشكلة ERR_TOO_MANY_REDIRECTS - احذفه بعد حل المشكلة
// Route::get('/debug-request', function (Request $request) {
//     return response()->json([
//         'path' => $request->path(),
//         'url' => $request->url(),
//         'fullUrl' => $request->fullUrl(),
//         'scheme' => $request->getScheme(),
//         'secure' => $request->secure(),
//         'host' => $request->getHost(),
//         'port' => $request->getPort(),
//         'headers' => [
//             'X-Forwarded-Proto' => $request->header('X-Forwarded-Proto'),
//             'X-Forwarded-Host' => $request->header('X-Forwarded-Host'),
//             'X-Forwarded-Port' => $request->header('X-Forwarded-Port'),
//         ],
//         'config' => [
//             'APP_URL' => config('app.url'),
//             'SESSION_SECURE_COOKIE' => config('session.secure'),
//         ],
//     ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
// })->name('debug.request');

Route::get('/set-locale/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session()->put('locale', $locale);
        session()->save();
    }
    $referer = request()->header('referer', '');
    $url = str_contains($referer, '/admin') ? url('/admin') : url()->previous();
    return redirect()->to($url);
})->name('set-locale')->where('locale', 'ar|en');

require __DIR__ . '/web/web.php';
if (config('kiwi_launch.enabled')) {
    // The old English admin template is retired: its URLs go to the Arabic Filament login.
    $toPanelLogin = fn () => redirect()->to(\Filament\Facades\Filament::getPanel('admin')->getLoginUrl());
    Route::get('/login', $toPanelLogin)->name('login');
    Route::get('/dashboard', $toPanelLogin)->name('dashboard');
} else {
    require __DIR__ . '/web/admin.php';
    require __DIR__ . '/web/auth.php';
}
require __DIR__ . '/web/contact.php';

Route::post('/subscribers', [SubscriberController::class, 'store'])->name('subscribers.store');

Route::get('/api/portfolio', \App\Http\Controllers\PortfolioController::class)->name('portfolio.catalog');


// Kiwi4art release frontend is opt-in.
if (config('kiwi_launch.enabled')) {
    require __DIR__ . '/web/launch.php';
} else {
    Route::get('/robots.txt', fn () => config('kiwi.staging_noindex')
        ? \App\Support\KiwiRobots::response(false)
        : response()->file(base_path('release-frontend/legacy-robots.txt'), ['Content-Type'=>'text/plain; charset=UTF-8']));
    Route::get('/favicon.ico', fn () => response()->file(base_path('release-frontend/legacy-favicon.ico'), ['Content-Type'=>'image/x-icon']));
}
