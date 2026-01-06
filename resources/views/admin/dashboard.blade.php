@extends('layouts.admin')
@section('title','Dashboard Admin')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-extrabold tracking-tight">Dashboard Admin</h1>
    <p class="text-muted mt-2">Kelola laporan masuk, jadwal pengangkutan, dan monitoring progres.</p>
  </div>

  @php
    $total = $total ?? 0;
    $pending = $pending ?? 0;
    $proses = $proses ?? 0;
    $selesai = $selesai ?? 0;
  @endphp

  <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="glass-card p-6">
      <div class="text-sm font-bold text-slate-600">Total Laporan</div>
      <div class="text-3xl font-extrabold mt-2">{{ $total }}</div>
      <div class="text-xs text-muted mt-3">Semua laporan yang masuk.</div>
    </div>
    <div class="glass-card p-6">
      <div class="text-sm font-bold text-slate-600">Menunggu</div>
      <div class="text-3xl font-extrabold mt-2">{{ $pending }}</div>
      <div class="text-xs text-muted mt-3">Butuh penjadwalan.</div>
    </div>
    <div class="glass-card p-6">
      <div class="text-sm font-bold text-slate-600">Proses</div>
      <div class="text-3xl font-extrabold mt-2">{{ $proses }}</div>
      <div class="text-xs text-muted mt-3">Sedang dikerjakan.</div>
    </div>
    <div class="glass-card p-6">
      <div class="text-sm font-bold text-slate-600">Selesai</div>
      <div class="text-3xl font-extrabold mt-2">{{ $selesai }}</div>
      <div class="text-xs text-muted mt-3">Sudah ditangani.</div>
    </div>
  </div>

  <div class="mt-8 glass-soft p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <div class="font-extrabold text-lg">Masuk ke daftar laporan</div>
      <div class="text-sm text-muted">Atur jadwal & assign petugas sesuai flow.</div>
    </div>
    <a class="btn-primary" href="{{ route('admin.laporan') }}">Buka Laporan</a>
  </div>
@endsection
