<?php

use App\Http\Controllers\ContentController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});


Route::controller(ContentController::class)->middleware('auth')->prefix('contents')->group(function () {
    Route::get('/services', 'indexServices')->name('contents.services');
    // Route::put('/services', 'update')->name('services.update');
    // Route::post('/services', 'store')->name('services.store');
    Route::get('/about', 'indexAbout')->name('contents.about');
    Route::get('/questions', 'indexQuestions')->name('contents.questions');
    Route::get('/team', 'indexTeam')->name('contents.team');
    Route::get('/client', 'indexClient')->name('contents.clients');
});

Route::resource('contents', ContentController::class)->middleware('auth');
Route::resource('subscribers', SubscriberController::class)->middleware('auth');

// Route::resource('contents', ContentController::class);

// Route::controller(SettingController::class)->prefix('setting')->group(function())
Route::resource('setting', SettingController::class)->middleware('auth');
