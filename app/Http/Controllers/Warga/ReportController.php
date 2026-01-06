<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create()
    {
        return view('warga.report.create');
    }

    public function store(Request $request)
    {
        // Sesuai skenario: lokasi, deskripsi, jenis sampah, foto :contentReference[oaicite:6]{index=6}
        $validated = $request->validate([
            'location_address' => ['required','string','max:255'],
            'waste_type' => ['required','in:organik,anorganik,plastik,kertas,kaca,logam,elektronik,campuran'],
            'description' => ['nullable','string'],
            'photo' => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
            'latitude' => ['nullable','numeric'],
            'longitude' => ['nullable','numeric'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        Report::create([
            'user_id' => auth()->id(),
            'location_address' => $validated['location_address'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'waste_type' => $validated['waste_type'],
            'description' => $validated['description'] ?? null,
            'photo_path' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('warga.riwayat')->with('success', 'Laporan berhasil dikirim.');
    }

    public function history()
    {
        $reports = Report::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('warga.report.history', compact('reports'));
    }
}
