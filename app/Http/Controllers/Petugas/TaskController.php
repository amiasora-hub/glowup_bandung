<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['report.user'])
            ->where('officer_id', auth()->id()) // FIX: dari petugas_id -> officer_id
            ->where('status', '!=', 'completed')
            ->orderBy('pickup_date', 'asc')
            ->orderBy('pickup_time', 'asc')
            ->get();

        return view('petugas.task.index', compact('schedules'));
    }

    public function complete(Request $request, $scheduleId)
    {
        $schedule = Schedule::with('report')->findOrFail($scheduleId);

        // FIX: dari petugas_id -> officer_id
        if ((int) $schedule->officer_id !== (int) auth()->id()) {
            abort(403, 'Tidak boleh mengubah jadwal petugas lain.');
        }

        // Update status jadwal
        $schedule->update([
            'status' => 'completed',
        ]);

        // Update status laporan terkait
        if ($schedule->report) {
            $schedule->report->update([
                'status' => 'completed',
            ]);
        }

        return redirect()
            ->route('petugas.jadwal')
            ->with('success', 'Tugas berhasil ditandai selesai.');
    }
}
