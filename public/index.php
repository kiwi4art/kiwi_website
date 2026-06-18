<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// تشخيص ERR_TOO_MANY_REDIRECTS - يعمل قبل تحميل Laravel (يتجاوز route cache)
// احذف هذا البلوك بعد حل المشكلة
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if (str_contains($requestUri, 'debug-request') || str_contains($requestUri, '__debug__')) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'request_uri' => $requestUri,
        'X-Forwarded-Proto' => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'not set',
        'X-Forwarded-Host' => $_SERVER['HTTP_X_FORWARDED_HOST'] ?? 'not set',
        'X-Forwarded-Port' => $_SERVER['HTTP_X_FORWARDED_PORT'] ?? 'not set',
        'HTTPS' => $_SERVER['HTTPS'] ?? 'not set',
        'REQUEST_SCHEME' => $_SERVER['REQUEST_SCHEME'] ?? 'not set',
        'SERVER_PORT' => $_SERVER['SERVER_PORT'] ?? 'not set',
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__ . '/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__ . '/../bootstrap/app.php')
    ->handleRequest(Request::capture());
