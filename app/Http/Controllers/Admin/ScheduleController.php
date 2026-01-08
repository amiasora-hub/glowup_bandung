<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $q = Schedule::with(['report.user', 'officer'])
            ->orderBy('pickup_date', 'asc')
            ->orderBy('pickup_time', 'asc');

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($qq) use ($s) {
                $qq->where('pickup_location', 'like', "%{$s}%")
                   ->orWhereHas('report', fn($r) => $r->where('location_address', 'like', "%{$s}%"))
                   ->orWhereHas('report.user', fn($u) => $u->where('name', 'like', "%{$s}%"));
            });
        }

        $schedules = $q->paginate(10)->withQueryString();

        return view('admin.schedule.index', compact('schedules'));
    }

    public function create($reportId)
    {
        $report = Report::with('user')->findOrFail($reportId);

        if ($report->status === 'completed') {
            return redirect()->route('admin.laporan.show', $report->id)
                ->with('error', 'Laporan sudah selesai, tidak bisa dijadwalkan.');
        }

        // petugas list
        $officers = User::where('role', 'petugas')->orderBy('name')->get();

        // kalau sudah pernah dibuat jadwal (unique report_id), arahkan ke edit
        $existing = Schedule::where('report_id', $report->id)->first();
        if ($existing) {
            return redirect()->route('admin.jadwal.edit', $existing->id)
                ->with('info', 'Jadwal untuk laporan ini sudah ada. Silakan ubah jadwal.');
        }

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

        // pastikan officer memang role petugas
        $isPetugas = User::where('id', $data['officer_id'])->where('role', 'petugas')->exists();
        if (!$isPetugas) {
            return back()->withInput()->withErrors(['officer_id' => 'User yang dipilih bukan petugas.']);
        }

        DB::transaction(function () use ($report, $data) {
            Schedule::create([
                'report_id'       => $report->id,
                'officer_id'      => $data['officer_id'],
                'pickup_date'     => $data['pickup_date'],
                'pickup_time'     => $data['pickup_time'],
                'pickup_location' => $data['pickup_location'],
                'status'          => 'scheduled',
            ]);

            // update status laporan
            $report->update(['status' => 'scheduled']);
        });

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal berhasil dibuat.');
    }

    public function edit(Schedule $schedule)
    {
        $schedule->load(['report.user', 'officer']);
        $officers = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.schedule.edit', compact('schedule', 'officers'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $data = $request->validate([
            'officer_id'      => ['required', 'exists:users,id'],
            'pickup_date'     => ['required', 'date'],
            'pickup_time'     => ['required'],
            'pickup_location' => ['required', 'string', 'max:255'],
            'status'          => ['required', 'in:scheduled,completed'],
        ]);

        $isPetugas = User::where('id', $data['officer_id'])->where('role', 'petugas')->exists();
        if (!$isPetugas) {
            return back()->withInput()->withErrors(['officer_id' => 'User yang dipilih bukan petugas.']);
        }

        DB::transaction(function () use ($schedule, $data) {
            $schedule->update([
                'officer_id'      => $data['officer_id'],
                'pickup_date'     => $data['pickup_date'],
                'pickup_time'     => $data['pickup_time'],
                'pickup_location' => $data['pickup_location'],
                'status'          => $data['status'],
            ]);

            // sinkron status laporan
            $report = $schedule->report;
            if ($report) {
                $report->update([
                    'status' => $data['status'] === 'completed' ? 'completed' : 'scheduled'
                ]);
            }
        });

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        DB::transaction(function () use ($schedule) {
            $report = $schedule->report;

            $schedule->delete();

            // kalau jadwal dihapus, laporan balik ke pending (asal belum completed)
            if ($report && $report->status !== 'completed') {
                $report->update(['status' => 'pending']);
            }
        });

        return redirect()->route('admin.jadwal')->with('success', 'Jadwal berhasil dihapus.');
    }
}
