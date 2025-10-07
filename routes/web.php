<?php

use App\Http\Controllers\V1\AuthController;
use App\Http\Controllers\V1\GameController;
use App\Http\Controllers\V1\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showRegisterForm'])->name('show.register.form');
Route::post('/auth/register', [AuthController::class, 'register'])->name('user.register');

Route::middleware(['validate.link'])->group(function () {
    Route::prefix('lucky-game/{link}')->group(function () {
        Route::get('/', [GameController::class, 'show'])->name('dashboard');
        Route::post('/imfeelinglucky', [GameController::class, 'imFeelingLucky'])->name('imfeelinglucky');
        Route::get('/history', [GameController::class, 'getHistory'])->name('history');
    });

    Route::prefix('link/{link}')->group(function () {
        Route::post('/regenerate', [LinkController::class, 'regenerate'])->name('link.regenerate');
        Route::post('/deactivate', [LinkController::class, 'deactivate'])->name('link.deactivate');
    });
});
