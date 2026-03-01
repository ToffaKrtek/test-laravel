<?php

// Routes for the application
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware('web');

Route::post('/upload', [App\Http\Controllers\FileController::class, 'upload'])->middleware('web');
Route::post('/process-job', [App\Http\Controllers\QueueController::class, 'processJob'])->middleware('web');