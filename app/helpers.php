<?php

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

if (!function_exists('uploadFileInPublic')) {
    function uploadFileInPublic($file, $path)
    {
        return Storage::disk('public')->put($path, $file);
    }
}

if (!function_exists('deleteFileInPublic')) {
    function deleteFileInPublic($path)
    {
        return Storage::disk('public')->delete($path);
    }
}

if (!function_exists('checkExistsFileInPublic')) {
    function checkExistsFileInPublic($path)
    {
        return Storage::disk('public')->exists($path);
    }
}
if (!function_exists('locale')) {
    function locale()
    {
        return App::getLocale();
    }
}
if (!function_exists('user')) {
    function user(): Authenticatable|User|null
    {
        return Auth::user();
    }
}

if (!function_exists('userCheck')) {
    function userCheck()
    {
        return Auth::check();
    }
}

if (!function_exists('userLogut')) {
    function userLogut()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
