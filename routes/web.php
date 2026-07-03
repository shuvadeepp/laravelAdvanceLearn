<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Services\PaymentService;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function (PaymentService $paymentService) {
    echo $paymentService->pay(100);
    return view('welcome');
});


Route::get('/pay/{amount}', [PaymentController::class, 'pay']);