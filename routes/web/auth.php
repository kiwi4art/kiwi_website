<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::put('/update', [AuthController::class, 'update'])->middleware('auth')->name('user.update');
Route::get('/profile', [AuthController::class, 'showProfile'])->middleware('auth')->name('user.profile');
