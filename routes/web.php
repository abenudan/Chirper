<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Chirp;

Route::post('/chirps', [HomeController::class, 'store']);
Route::get('/', [HomeController::class, 'index']);


