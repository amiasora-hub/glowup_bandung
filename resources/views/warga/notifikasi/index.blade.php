@extends('layouts.warga')
@section('title','Notifikasi')

@section('content')
@php
  $notifications = $notifications ?? $items ?? collect();
@endphp

<div class="space-y-6">
  <div class="gub-card">
    <div class="gub-h2">Notifikasi</div>
    <div class="gub-muted mt-1">Update status laporan dan informasi penting.</div>
  </div>

  @if($notifications->count() === 0)
    <div class="gub-card text-center py-12">
      <div class="text-2xl font-black">Belum ada notifikasi</div>
      <div class="text-slate-600 mt-2">Kalau ada update dari admin/petugas, munculnya di sini.</div>
    </div>
  @else
    <div class="space-y-4">
      @foreach($notifications as $n)
        @php
          $title = data_get($n,'title') ?: 'Notifikasi';
          $msg = data_get($n,'message') ?: data_get($n,'body') ?: '-';
          $time = data_get($n,'created_at') ?: '-';
        @endphp
        <div class="gub-card flex items-start justify-between gap-4">
          <div>
            <div class="font-black text-lg">{{ $title }}</div>
            <div class="text-slate-700 mt-1">{{ $msg }}</div>
            <div class="text-xs text-slate-500 mt-3">{{ $time }}</div>
          </div>
          <span class="badge-info">🔔 Baru</span>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
