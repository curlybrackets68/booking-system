<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('register', [AuthController::class, 'registerForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('/', [AuthController::class, 'loginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('email/verify/{token?}/{email?}', [AuthController::class, 'verifyEmail'])->name('verification.verify');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.list');
    Route::post('bookings/store', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/list', [BookingController::class, 'bookingList'])->name('bookings.list');
});
