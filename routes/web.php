<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Chirp;

Route::post('/chirps', [HomeController::class, 'store']);
Route::get('/', [HomeController::class, 'index']);
Route::get('/chirps/{chirp}/edit', [HomeController::class, 'edit']);
Route::put('/chirps/{chirp}', [HomeController::class, 'update']);
Route::delete('/chirps/{chirp}', [HomeController::class, 'destroy']);

