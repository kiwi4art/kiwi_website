<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::controller(ContactController::class)->prefix('contact')->group(function () {
    Route::get('/', 'index')->middleware('auth')->name('contact.index');
    Route::get('/token', 'token')->middleware('throttle:30,1')->name('contact.token');
    Route::post('/', 'store')->middleware('throttle:5,1')->name('contact.store');
});
