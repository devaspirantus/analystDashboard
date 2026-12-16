<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [App\Http\Controllers\AnalystController::class, 'index'])->name('analyst');
Route::post('/upload',[App\Http\Controllers\AnalystController::class, 'upload'])->name('upload');
Route::post('/ask',[App\Http\Controllers\AnalystController::class, 'ask'])->name('ask');
Route::post('/reset',[App\Http\Controllers\AnalystController::class, 'reset'])->name('reset');