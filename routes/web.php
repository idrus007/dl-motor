<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\SewaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/list-motor', [MotorController::class, 'listMotorForUser'])->name('list-motor');
Route::get('/list-motor/{id}', [MotorController::class, 'showMotorForUser'])->name('list-motor.show');

Route::post('/list-motor/{id}', [SewaController::class, 'userSewaStore'])->name('list-motor.sewa.store');

Route::get('/sewa/payment/{id}', [SewaController::class, 'showPayment'])->name('sewa.payment');

Route::get('/sewa/success', function () {
    return view('success-sewa');
})->name('sewa.success');

Route::get('/payment/success', function () {
    return view('sewa.payment-success');
})->name('payment.success');

Route::get('/payment/pending', function () {
    return view('sewa.payment-pending');
})->name('payment.pending');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('/motor', MotorController::class);
    Route::resource('/sewa', SewaController::class);
});
