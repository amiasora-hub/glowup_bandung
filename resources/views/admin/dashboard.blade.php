@php
  $reports = $reports ?? collect();
  $total = $total ?? 0;
  $pending = $pending ?? 0;
  $scheduled = $scheduled ?? 0;
  $completed = $completed ?? 0;
@endphp
@extends('layouts.admin')
@section('title','Dashboard Admin')

@section('content')
  <div class="toolbar">
    <div>
      <h1 class="h1">Dashboard Admin</h1>
      <p class="sub">Kelola laporan masuk, jadwal pengangkutan, dan monitoring progres.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.laporan') }}">Buka Laporan</a>
  </div>

  <div style="height:14px"></div>

  <div class="grid-3">
    <div class="card stat">
      <div>
        <div class="k">Total Laporan</div>
        <div class="v">{{ $total ?? 0 }}</div>
        <div class="sub">Semua laporan yang masuk.</div>
      </div>
  
    </div>

    <div class="card stat">
      <div>
        <div class="k">Menunggu</div>
        <div class="v">{{ $pending ?? 0 }}</div>
        <div class="sub">Butuh penjadwalan.</div>
      </div>
     
    </div>

    <div class="card stat">
      <div>
        <div class="k">Selesai</div>
        <div class="v">{{ $completed ?? 0 }}</div>
        <div class="sub">Sudah ditangani.</div>
      </div>
     
    </div>
  </div>

  <div style="height:14px"></div>

  <div class="card" style="padding:14px">
    <div class="toolbar" style="margin-bottom:10px">
      <div style="font-weight:900">Laporan Masuk Terbaru</div>
      <input class="input search" id="q" placeholder="Cari laporan..." />
    </div>

    <div style="overflow:auto">
      <table class="table" id="tbl">
        <thead>
          <tr>
            <th style="width:70px">ID</th>
            <th>Nama Pelapor</th>
            <th>Lokasi</th>
            <th style="width:140px">Jenis</th>
            <th style="width:160px">Status</th>
            <th style="width:120px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $r)
            <tr>
              <td><b>#{{ $r->id }}</b></td>
              <td class="muted">{{ $r->user->name ?? '-' }}</td>
              <td class="muted">{{ $r->location_address }}</td>
              <td>{{ ucfirst($r->waste_type) }}</td>
              <td>
                <span class="badge {{ $r->status }}">
                  {{ $r->status === 'pending' ? 'Menunggu' : ($r->status === 'scheduled' ? 'Dijadwalkan' : 'Selesai') }}
                </span>
              </td>
              <td>
                <a class="btn btn-soft" href="{{ route('admin.laporan.show',$r->id) }}">Detail</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="muted">Belum ada data laporan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const q = document.getElementById('q');
  const tbl = document.getElementById('tbl');
  q?.addEventListener('input', () => {
    const term = q.value.toLowerCase();
    [...tbl.querySelectorAll('tbody tr')].forEach(tr => {
      tr.style.display = tr.innerText.toLowerCase().includes(term) ? '' : 'none';
    });
  });
});
</script>
@endsection
