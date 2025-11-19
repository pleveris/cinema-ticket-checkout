<?php

declare(strict_types=1);

use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('movie/{movie}', [MovieController::class, 'show'])->name('movie');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/schedules/{schedule}', [ScheduleController::class, 'show'])
    ->name('schedules.show');

Route::get('/cart', [CartController::class, 'show'])
    ->name('cart.show');

Route::post('/cart', [CartController::class, 'update'])
    ->name('cart.update');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders/{order:uuid}/confirmation', [OrderController::class, 'confirmation'])
    ->name('orders.confirmation');

require __DIR__.'/auth.php';
