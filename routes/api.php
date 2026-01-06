<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Warga\ReportApiController as WargaReportApiController;
use App\Http\Controllers\Api\Warga\NotificationApiController as WargaNotifApiController;

Route::middleware(['web','auth','role:warga'])->prefix('warga')->group(function () {
    Route::get('/reports', [WargaReportApiController::class, 'index']);
    Route::post('/reports', [WargaReportApiController::class, 'store']);

    Route::get('/notifications', [WargaNotifApiController::class, 'index']);
    Route::post('/notifications/{id}/read', [WargaNotifApiController::class, 'markRead']);
});
