<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FonepayController;

// Fonepay Routes
Route::get('/payment', [FonepayController::class, 'showPaymentForm'])->name('payment.form');
Route::post('/payment/fonepay', [FonepayController::class, 'initiatePayment'])->name('fonepay.initiate');
Route::any('/payment/fonepay/callback', [FonepayController::class, 'handleCallback'])->name('fonepay.callback');
Route::get('/payment/success', [FonepayController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/failure', [FonepayController::class, 'paymentFailure'])->name('payment.failure');