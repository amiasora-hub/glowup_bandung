@extends('layouts.admin')
@section('title', 'Detail Laporan')

@section('content')
<div class="mb-6 flex items-start justify-between gap-4">
  <div>
    <h1 class="text-3xl font-extrabold tracking-tight">Detail Laporan #{{ $report->id }}</h1>
    <p class="text-slate-500 mt-1">Cek informasi laporan warga & buat jadwal pick up.</p>
  </div>

  <a href="{{ route('admin.laporan') }}" class="glass-btn btn-ghost">← Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  {{-- LEFT: PHOTO + META --}}
  <div class="lg:col-span-2 space-y-6">
    <div class="glass glass-card">
      <div class="flex items-center justify-between mb-4">
        <div class="font-extrabold text-lg">Bukti Foto</div>
        <x-status-badge :value="$report->status ?? 'pending'" />
      </div>

      @if($report->photo_path)
        <img src="{{ asset('storage/'.$report->photo_path) }}"
             alt="Foto laporan"
             class="w-full max-h-[480px] object-cover rounded-2xl border border-white/60">
      @else
        <div class="h-[320px] rounded-2xl bg-white/40 border border-white/60 grid place-items-center text-slate-500">
          Tidak ada foto.
        </div>
      @endif
    </div>

    <div class="glass glass-card">
      <div class="font-extrabold text-lg mb-3">Deskripsi</div>
      <div class="text-slate-700 leading-relaxed">
        {{ $report->description ?: '-' }}
      </div>
    </div>
  </div>

  {{-- RIGHT: DETAILS + ACTION --}}
  <div class="space-y-6">
    <div class="glass glass-card">
      <div class="font-extrabold text-lg mb-4">Informasi Laporan</div>

      <div class="space-y-3 text-sm">
        <div>
          <div class="text-slate-500">Pelapor</div>
          <div class="font-bold">{{ optional($report->warga)->name ?? '-' }}</div>
          <div class="text-xs text-slate-500">{{ optional($report->warga)->email ?? '-' }}</div>
        </div>

        <div class="pt-2 border-t border-white/50">
          <div class="text-slate-500">Lokasi</div>
          <div class="font-bold text-slate-800">{{ $report->location_address ?? '-' }}</div>
        </div>

        <div class="pt-2 border-t border-white/50">
          <div class="text-slate-500">Jenis Sampah</div>
          <div class="font-bold">{{ ucfirst($report->waste_type ?? '-') }}</div>
        </div>

        <div class="pt-2 border-t border-white/50">
          <div class="text-slate-500">Tanggal Laporan</div>
          <div class="font-bold">
            {{ $report->created_at ? $report->created_at->format('Y-m-d H:i') : '-' }}
          </div>
        </div>
      </div>
    </div>

    <div class="glass glass-card">
      <div class="font-extrabold text-lg mb-2">Aksi Admin</div>
      <p class="text-sm text-slate-500 mb-4">
        Buat jadwal pick up untuk laporan ini (sesuai flow).
      </p>

      <a href="{{ route('admin.jadwal.create', $report->id) }}"
         class="glass-btn btn-primary inline-block w-full text-center">
        Buat Jadwal Pick Up →
      </a>
    </div>
  </div>
</div>
@endsection
