<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Schedule;
use App\Models\User;
use App\Notifications\PickupScheduled;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function create(int $reportId)
    {
        $report = Report::with('warga')->findOrFail($reportId);

        // daftar petugas
        $officers = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.schedule.create', compact('report', 'officers'));
    }

    public function store(Request $request, int $reportId)
    {
        // sesuai skenario admin: tanggal, waktu, lokasi :contentReference[oaicite:8]{index=8}
        $validated = $request->validate([
            'officer_id' => ['required','exists:users,id'],
            'pickup_date' => ['required','date'],
            'pickup_time' => ['required'],
            'pickup_location' => ['required','string','max:255'],
        ]);

        $report = Report::with('warga')->findOrFail($reportId);

        $schedule = Schedule::create([
            'report_id' => $report->id,
            'officer_id' => $validated['officer_id'],
            'pickup_date' => $validated['pickup_date'],
            'pickup_time' => $validated['pickup_time'],
            'pickup_location' => $validated['pickup_location'],
            'status' => 'scheduled',
        ]);

        // update status laporan jadi scheduled
        $report->update(['status' => 'scheduled']);

        // notifikasi ke warga (database)
        $report->warga->notify(new PickupScheduled($schedule));

        return redirect()->route('admin.laporan')->with('success', 'Jadwal berhasil disimpan.');
    }
}
