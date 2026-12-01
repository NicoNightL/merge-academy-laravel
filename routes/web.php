<?php

use Illuminate\Support\Facades\Route;

// Orchid Platform routes (includes auth)
if (config('platform.auth', true)) {
    require base_path('vendor/orchid/platform/routes/auth.php');
}

// Platform (Orchid Admin Panel)
Route::prefix('admin')->group(function () {
    require __DIR__.'/platform.php';
});

// Welcome page
Route::get('/', function () {
    return view('welcome');
});
