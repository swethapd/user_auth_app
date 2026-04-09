<?php

use App\Http\Controllers\AuthController;

Route::get('/signup', function() { return view('signup'); });
Route::get('/login', function() { return view('login'); });

// Form submissions
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);

// Dashboard and logout
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');