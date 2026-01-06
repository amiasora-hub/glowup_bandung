@extends('layouts.petugas')
@section('title','Dashboard Petugas')

@section('content')
  <div class="toolbar">
    <div>
      <h1 class="h1">Dashboard Petugas</h1>
      <p class="sub">Lihat jadwal pengangkutan dan tandai pekerjaan selesai.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('petugas.jadwal') }}">Buka Jadwal</a>
  </div>

  <div style="height:14px"></div>

  <div class="grid-3">
    <div class="card stat">
      <div>
        <div class="k">Tugas Aktif</div>
        <div class="v">{{ $active ?? 0 }}</div>
        <div class="sub">Jadwal yang harus dikerjakan.</div>
      </div>
      <div class="icon">⏱</div>
    </div>
    <div class="card stat">
      <div>
        <div class="k">Selesai Hari Ini</div>
        <div class="v">{{ $doneToday ?? 0 }}</div>
        <div class="sub">Sudah selesai ditandai.</div>
      </div>
      <div class="icon">✓</div>
    </div>
    <div class="card stat">
      <div>
        <div class="k">Total Selesai</div>
        <div class="v">{{ $done ?? 0 }}</div>
        <div class="sub">Akumulasi tugas selesai.</div>
      </div>
      <div class="icon">#</div>
    </div>
  </div>
@endsection
