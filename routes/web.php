<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Chirp;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::view('/register', 'auth.register')->name('register')->middleware('guest');
Route::post('/register', RegisteredUserController::class)->middleware('guest');
Route::post('/chirps', [HomeController::class, 'store']);
Route::get('/', [HomeController::class, 'index']);
Route::get('/chirps/{chirp}/edit', [HomeController::class, 'edit']);
Route::put('/chirps/{chirp}', [HomeController::class, 'update']);
Route::delete('/chirps/{chirp}', [HomeController::class, 'destroy']);

