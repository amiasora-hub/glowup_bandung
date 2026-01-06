<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\User;
use App\Notifications\ReportCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class TaskController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('report.warga')
            ->where('officer_id', auth()->id())
            ->latest('pickup_date')
            ->get();

        return view('petugas.task.index', compact('schedules'));
    }

    public function complete(int $scheduleId)
    {
        $schedule = Schedule::with('report.warga')->findOrFail($scheduleId);

        // status jadwal selesai
        $schedule->update(['status' => 'completed']);

        // status laporan selesai
        $schedule->report->update(['status' => 'completed']);

        // notifikasi ke warga & admin (sesuai use case) :contentReference[oaicite:9]{index=9}
        $schedule->report->warga->notify(new ReportCompleted($schedule->report));

        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new ReportCompleted($schedule->report));

        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }
}
