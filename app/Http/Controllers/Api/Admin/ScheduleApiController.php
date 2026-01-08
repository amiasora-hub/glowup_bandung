<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\User;
use App\Models\Report;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['report.user', 'officer'])
            ->orderBy('pickup_date', 'asc')
            ->orderBy('pickup_time', 'asc')
            ->get();

        return view('admin.schedule.index', compact('schedules'));
    }

    public function create($reportId)
    {
        $report = Report::with('user')->findOrFail($reportId);

        // ambil user role petugas untuk dropdown
        $officers = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.schedule.create', compact('report', 'officers'));
    }

    public function store(Request $request, $reportId)
    {
        $report = Report::findOrFail($reportId);

        $data = $request->validate([
            'officer_id'      => ['required', 'exists:users,id'],
            'pickup_date'     => ['required', 'date'],
            'pickup_time'     => ['required'],
            'pickup_location' => ['required', 'string', 'max:255'],
        ]);

        // create atau update jadwal (1 report = 1 schedule)
        $schedule = Schedule::updateOrCreate(
            ['report_id' => $report->id],
            [
                'officer_id'      => $data['officer_id'],
                'pickup_date'     => $data['pickup_date'],
                'pickup_time'     => $data['pickup_time'],
                'pickup_location' => $data['pickup_location'],
                'status'          => 'scheduled',
            ]
        );

        // update status laporan
        $report->update(['status' => 'scheduled']);

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal berhasil dibuat.');
    }
}
