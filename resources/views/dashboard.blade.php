@extends('layouts.warga')
@section('title','Dashboard Warga')

@section('content')
@php
  $pending = $pending ?? data_get($stats ?? null, 'pending', 0);
  $scheduled = $scheduled ?? data_get($stats ?? null, 'scheduled', 0);
  $done = $done ?? data_get($stats ?? null, 'done', 0);
@endphp

<div class="space-y-6">
  <div class="gub-card">
    <div class="gub-h2">Dashboard Warga</div>
    <div class="gub-muted mt-1">Pantau status laporan sampahmu secara real-time.</div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <div class="gub-stat">
      <div>
        <div class="gub-kicker">Pending</div>
        <div class="text-4xl font-black mt-1">{{ $pending }}</div>
        <div class="text-sm text-slate-600 mt-2">Menunggu diproses admin.</div>
      </div>
      <div class="gub-stat-icon">
        <span class="text-xl">⏳</span>
      </div>
    </div>

    <div class="gub-stat">
      <div>
        <div class="gub-kicker">Dijadwalkan</div>
        <div class="text-4xl font-black mt-1">{{ $scheduled }}</div>
        <div class="text-sm text-slate-600 mt-2">Sudah ada jadwal angkut.</div>
      </div>
      <div class="gub-stat-icon">
        <span class="text-xl">🗓️</span>
      </div>
    </div>

    <div class="gub-stat">
      <div>
        <div class="gub-kicker">Selesai</div>
        <div class="text-4xl font-black mt-1">{{ $done }}</div>
        <div class="text-sm text-slate-600 mt-2">Sudah ditangani petugas.</div>
      </div>
      <div class="gub-stat-icon">
        <span class="text-xl">✅</span>
      </div>
    </div>
  </div>

  <div class="gub-card flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
    <div>
      <div class="text-xl font-extrabold">Butuh lapor cepat?</div>
      <div class="text-slate-600 mt-1">Masuk ke halaman pelaporan dan pilih lokasi lewat peta.</div>
    </div>
    <a href="{{ url('/warga/lapor') }}" class="btn-primary px-6 py-4 min-w-[220px]">
      ➕ Buat Laporan
    </a>
  </div>
</div>
@endsection
