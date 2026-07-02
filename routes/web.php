<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Chirp;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LogoutController;

Route::view('/login', 'auth.login')->name('login')->middleware('guest');
Route::post('/login', AuthenticatedSessionController::class)->middleware('guest');
Route::post('/logout', LogoutController::class)->name('logout')->middleware('auth');
Route::view('/register', 'auth.register')->name('register')->middleware('guest');
Route::post('/register', RegisteredUserController::class)->middleware('guest');
Route::get('/', [HomeController::class, 'index']);
Route::middleware('auth')->group(function () {
    Route::post('/chirps', [HomeController::class, 'store']);
    Route::get('/chirps/{chirp}/edit', [HomeController::class, 'edit']);
    Route::put('/chirps/{chirp}', [HomeController::class, 'update']);
    Route::delete('/chirps/{chirp}', [HomeController::class, 'destroy']);
});

