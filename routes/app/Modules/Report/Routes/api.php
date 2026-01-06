<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Warga\ReportApiController as WargaReportApiController;

Route::middleware(['web','auth','role:warga'])->prefix('warga')->group(function () {
    Route::get('/reports', [WargaReportApiController::class, 'index']);
    Route::post('/reports', [WargaReportApiController::class, 'store']);
});
