<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('warga','schedule')
            ->latest()
            ->get();

        return view('admin.report.index', compact('reports'));
    }

    public function show(int $id)
    {
        $report = Report::with('warga','schedule')->findOrFail($id);

        // Sesuai use case: saat admin lihat detail, sistem menandai "sudah dilihat" :contentReference[oaicite:7]{index=7}
        if (!$report->viewed_at) {
            $report->update(['viewed_at' => now()]);
        }

        return view('admin.report.show', compact('report'));
    }
}
