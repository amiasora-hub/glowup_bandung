<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $schedules = Schedule::where('petugas_id', auth()->id())
            ->where('status', '!=', 'completed')
            ->orderBy('pickup_date', 'asc')
            ->get();

        return view('petugas.task.index', compact('schedules'));
    }

    public function complete(Request $request, $scheduleId)
    {
        $schedule = Schedule::findOrFail($scheduleId);

        if ($schedule->petugas_id !== auth()->id()) {
            abort(403);
        }

        $schedule->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->route('petugas.jadwal')->with('success', 'Jadwal berhasil ditandai selesai');
    }
}
