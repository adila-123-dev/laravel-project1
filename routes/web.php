<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
Route::get('/', function () {
    return view('home');
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::middleware(['auth'])->group(function () {
    Route::get('/order', function () { return view('order'); })->name('order.index');
    Route::get('/dashboard', function () { return redirect()->route('order.index'); })->name('dashboard');
    Route::get('/profile', function () { return redirect()->route('order.index'); })->name('profile.edit');
    Route::patch('/profile', function () { return redirect()->route('order.index'); })->name('profile.update');
    Route::delete('/profile', function () { return redirect()->route('order.index'); })->name('profile.destroy');

    // Payment
    Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.create');
    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment'])->name('payment.verify');
});
Route::middleware(['auth'])->group(function () {
    // ... your existing routes ...
    
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
});