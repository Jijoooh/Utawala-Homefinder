<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Payment\MpesaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// M-Pesa Payment Routes
Route::prefix('mpesa')->group(function () {
    // Public routes (callback endpoints)
    Route::post('/callback', [MpesaController::class, 'handleCallback'])->name('mpesa.callback');
    Route::post('/c2b/validation', [MpesaController::class, 'c2bValidation'])->name('mpesa.c2b.validation');
    Route::post('/c2b/confirmation', [MpesaController::class, 'c2bConfirmation'])->name('mpesa.c2b.confirmation');

    // Protected routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/initiate-payment', [MpesaController::class, 'initiatePayment'])->name('mpesa.initiate');
        Route::post('/query-status', [MpesaController::class, 'queryStatus'])->name('mpesa.query');
        Route::post('/b2c-payment', [MpesaController::class, 'sendB2CPayment'])->name('mpesa.b2c');
    });
});
