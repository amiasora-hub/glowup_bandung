@extends('layouts.warga')
@section('title','Dashboard Warga')

@section('content')
@php
  $pending = $pending ?? 0;
  $scheduled = $scheduled ?? ($dijadwalkan ?? 0);
  $done = $done ?? ($selesai ?? 0);
@endphp

<section class="gub-glass gub-card p-7">
  <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
    <div>
      <h1 class="text-4xl font-black tracking-tight text-slate-900">Dashboard Warga</h1>
      <p class="mt-2 text-slate-600">Pantau status laporan sampahmu secara real-time.</p>
    </div>

    <a href="{{ url('/warga/lapor') }}" class="gub-btn gub-btn-primary">
      + Buat Laporan
    </a>
  </div>

  <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="gub-glass gub-card p-5">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-sm font-bold text-slate-600">Pending</div>
          <div class="text-4xl font-black mt-1">{{ $pending }}</div>
          <div class="text-sm text-slate-600 mt-2">Menunggu diproses admin.</div>
        </div>
        <div class="h-11 w-11 rounded-2xl flex items-center justify-center"
             style="background: rgba(245,158,11,.16); border:1px solid rgba(245,158,11,.22);">
          <span class="font-black" style="color: rgb(161,98,7);">!</span>
        </div>
      </div>
    </div>

    <div class="gub-glass gub-card p-5">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-sm font-bold text-slate-600">Dijadwalkan</div>
          <div class="text-4xl font-black mt-1">{{ $scheduled }}</div>
          <div class="text-sm text-slate-600 mt-2">Sudah ada jadwal angkut.</div>
        </div>
        <div class="h-11 w-11 rounded-2xl flex items-center justify-center"
             style="background: rgba(37,99,235,.14); border:1px solid rgba(37,99,235,.22);">
          <span class="font-black" style="color: rgb(30,64,175);">📅</span>
        </div>
      </div>
    </div>

    <div class="gub-glass gub-card p-5">
      <div class="flex items-start justify-between">
        <div>
          <div class="text-sm font-bold text-slate-600">Selesai</div>
          <div class="text-4xl font-black mt-1">{{ $done }}</div>
          <div class="text-sm text-slate-600 mt-2">Sudah ditangani petugas.</div>
        </div>
        <div class="h-11 w-11 rounded-2xl flex items-center justify-center"
             style="background: rgba(16,185,129,.14); border:1px solid rgba(16,185,129,.22);">
          <span class="font-black" style="color: rgb(4,120,87);">✓</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mt-6 gub-glass gub-card p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <div class="text-lg font-black text-slate-900">Butuh lapor cepat?</div>
      <div class="text-slate-600 text-sm mt-1">Langsung buat laporan baru biar segera dijadwalkan admin.</div>
    </div>
    <a href="{{ url('/warga/lapor') }}" class="gub-btn gub-btn-primary">Buat Laporan Sekarang</a>
  </div>
</section>
@endsection
