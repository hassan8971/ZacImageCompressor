<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

Route::get('/', function () {
    return view('squoosh');
});

Route::post('/optimize', [ImageController::class, 'process'])->name('optimize');

Route::get('/download-image/{filename}', [ImageController::class, 'download'])->name('download.image');