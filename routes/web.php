<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InferenceController;
use App\Http\Controllers\ModelController;

Route::get('/', function () {
    return view('home');
});

// API Routes
Route::post('/api/infer', [InferenceController::class, 'infer']);
Route::get('/api/model-stats', [ModelController::class, 'stats']);
