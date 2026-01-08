<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Warga\ReportController as WargaReportController;
use App\Http\Controllers\Warga\NotificationController as WargaNotificationController;

use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;

use App\Http\Controllers\Petugas\TaskController as PetugasTaskController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        default   => redirect()->route('warga.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:warga'])->group(function () {
    Route::get('/warga/dashboard', fn () => view('warga.dashboard'))->name('warga.dashboard');

    Route::get('/warga/lapor', [WargaReportController::class, 'create'])->name('warga.lapor');
    Route::post('/warga/lapor', [WargaReportController::class, 'store'])->name('warga.lapor.store');

    Route::get('/warga/riwayat', [WargaReportController::class, 'history'])->name('warga.riwayat');

    Route::get('/warga/jadwal', fn () => view('warga.jadwal'))->name('warga.jadwal');

    Route::get('/warga/notifikasi', [WargaNotificationController::class, 'index'])->name('warga.notifikasi');
    Route::post('/warga/notifikasi/{id}/read', [WargaNotificationController::class, 'markRead'])->name('warga.notifikasi.read');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');

    Route::get('/admin/laporan', [AdminReportController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/laporan/{id}', [AdminReportController::class, 'show'])->name('admin.laporan.show');

    Route::get('/admin/jadwal/{reportId}/buat', [AdminScheduleController::class, 'create'])->name('admin.jadwal.create');
    Route::post('/admin/jadwal/{reportId}/buat', [AdminScheduleController::class, 'store'])->name('admin.jadwal.store');
    Route::get('/admin/jadwal', [AdminScheduleController::class, 'index'])->name('admin.jadwal');
    Route::get('/admin/jadwal', function () {
    return view('admin.schedule.index');
})->name('admin.jadwal');

});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', fn () => view('petugas.dashboard'))->name('petugas.dashboard');

    Route::get('/petugas/jadwal', [PetugasTaskController::class, 'index'])->name('petugas.jadwal');
    Route::post('/petugas/jadwal/{scheduleId}/selesai', [PetugasTaskController::class, 'complete'])->name('petugas.jadwal.selesai');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
