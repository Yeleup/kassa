<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\ProfilePointOfSaleController;

Route::middleware(['auth'])->group(function () {
    Route::post('/admin/{tenant}/profile/switch-pos', [ProfilePointOfSaleController::class, 'select'])
        ->name('profile.switch-pos.select');
});
