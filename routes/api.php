<?php

use App\Http\Controllers\Api\DinosaurController;
use Illuminate\Support\Facades\Route;

Route::get('/dinosaurs', [DinosaurController::class, 'index']);
Route::get('/dinosaurs/{dinosaur}', [DinosaurController::class, 'show']);