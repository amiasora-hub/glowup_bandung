<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $reports = Report::with('user')
            ->latest()
            ->take(8)
            ->get();

        $total     = Report::count();
        $pending   = Report::where('status', 'pending')->count();
        $scheduled = Report::where('status', 'scheduled')->count();
        $completed = Report::where('status', 'completed')->count();

        return view('admin.dashboard', compact('reports', 'total', 'pending', 'scheduled', 'completed'));
    }
}
