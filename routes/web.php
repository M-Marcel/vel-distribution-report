<?php

use App\Http\Controllers\CommissionReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/commission-report');

Route::get('/commission-report', [CommissionReportController::class, 'index'])
    ->name('commission-report.index');

Route::get('/commission-report/order-items/{orderId}', [CommissionReportController::class, 'orderItems'])
    ->name('commission-report.order-items')
    ->where('orderId', '[0-9]+');
