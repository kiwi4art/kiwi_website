<?php

/**
 * تشخيص ERR_TOO_MANY_REDIRECTS
 * ارفع هذا الملف إلى public/ على السيرفر ثم زر: https://kiwi4art.com/test-debug.php
 * احذفه بعد حل المشكلة
 */
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => 'OK - Request reached PHP without redirect',
    'request_uri' => $_SERVER['REQUEST_URI'] ?? 'not set',
    'X-Forwarded-Proto' => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'not set',
    'X-Forwarded-Host' => $_SERVER['HTTP_X_FORWARDED_HOST'] ?? 'not set',
    'X-Forwarded-Port' => $_SERVER['HTTP_X_FORWARDED_PORT'] ?? 'not set',
    'HTTPS' => $_SERVER['HTTPS'] ?? 'not set',
    'REQUEST_SCHEME' => $_SERVER['REQUEST_SCHEME'] ?? 'not set',
    'SERVER_PORT' => $_SERVER['SERVER_PORT'] ?? 'not set',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
