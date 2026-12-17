<?php

use App\Http\Controllers\Admin\DinosaurController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

// Tikai tiem, kas NAV pieteikušies
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Tikai pieteikušamies administratoram
Route::middleware('auth')->group(function () {
    Route::get('/admin', [DinosaurController::class, 'index'])->name('dashboard');
    Route::resource('/admin/dinosaurs', DinosaurController::class)->except(['index', 'show']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});