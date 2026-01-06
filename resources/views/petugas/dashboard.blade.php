@extends('layouts.petugas')
@section('title','Dashboard Petugas')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-extrabold tracking-tight">Dashboard Petugas</h1>
    <p class="text-muted mt-2">Lihat jadwal pengangkutan dan tandai pekerjaan selesai.</p>
  </div>

  <div class="glass-soft p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <div class="font-extrabold text-lg">Jadwal hari ini</div>
      <div class="text-sm text-muted">Semua tugas pengangkutan yang ditugaskan ke kamu.</div>
    </div>
    <a class="btn-primary" href="{{ route('petugas.jadwal') }}">Buka Jadwal</a>
  </div>
@endsection
