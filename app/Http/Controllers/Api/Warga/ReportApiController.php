<?php

namespace App\Http\Controllers\Api\Warga;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportApiController extends Controller
{
    public function index()
    {
        $reports = Report::where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'data' => $reports
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_address' => 'required|string|max:255',
            'waste_type' => 'required|in:organik,anorganik,plastik,kertas,kaca,logam,elektronik,campuran',
            'photo' => 'nullable|image|max:2048',
            'description' => 'nullable|string',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        $report = Report::create([
            'user_id' => auth()->id(),
            'location_address' => $validated['location_address'],
            'waste_type' => $validated['waste_type'],
            'description' => $validated['description'] ?? null,
            'photo_path' => $photoPath,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim',
            'data' => $report
        ], 201);
    }
}
