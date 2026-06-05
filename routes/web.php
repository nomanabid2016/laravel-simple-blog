<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PostController;

Route::inertia('/', 'Welcome')->name('home');
Route::get('/about', [AboutController::class,'index']);
Route::resource('posts', PostController::class);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
