<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $total     = Report::count();
        $pending   = Report::where('status', 'pending')->count();
        $scheduled = Report::where('status', 'scheduled')->count();
        $completed = Report::where('status', 'completed')->count();

        // Laporan terbaru buat table di dashboard (kalau view kamu butuh $reports)
        $reports = Report::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'total', 'pending', 'scheduled', 'completed', 'reports'
        ));
    }
}
