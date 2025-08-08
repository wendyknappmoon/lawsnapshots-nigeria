<?php

use Modules\Payment\Http\Controllers\PaymentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('payment')->group(function () {
    Route::post('/pay', [PaymentController::class, 'redirectToGateway'])->name('payment.pay');
    Route::get('/callback', [PaymentController::class, 'handleCallback'])->name('payment.callback');
});
