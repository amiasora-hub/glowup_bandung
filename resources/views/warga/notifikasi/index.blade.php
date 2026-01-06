@extends('layouts.warga')
@section('title','Notifikasi')

@section('content')
<div class="card-glass" style="padding:22px">
  <div class="toolbar">
    <div>
      <h1 class="h1">Notifikasi</h1>
      <p class="sub">Update status laporan dan jadwal pengangkutan.</p>
    </div>
  </div>

  <div style="height:14px"></div>

  <div class="card" style="padding:14px">
    @forelse($notifications as $n)
      <div class="card-glass" style="padding:14px; margin-bottom:10px">
        <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start">
          <div>
            <div style="font-weight:900">{{ $n->title ?? 'Notifikasi' }}</div>
            <div class="sub">{{ $n->message ?? '-' }}</div>
            <div class="sub" style="font-size:13px; margin-top:6px">{{ $n->created_at }}</div>
          </div>
          @if(empty($n->read_at))
            <form method="POST" action="{{ route('warga.notifikasi.read', $n->id) }}">
              @csrf
              <button class="btn btn-soft" type="submit">Tandai dibaca</button>
            </form>
          @else
            <span class="badge completed">Sudah dibaca</span>
          @endif
        </div>
      </div>
    @empty
      <div class="alert info">Belum ada notifikasi.</div>
    @endforelse
  </div>
</div>
@endsection
