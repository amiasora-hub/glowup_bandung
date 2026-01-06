@extends('layouts.warga')
@section('title','Dashboard Warga')

@section('content')
  <div class="card-glass" style="padding:22px">
    <div class="toolbar">
      <div>
        <h1 class="h1">Dashboard Warga</h1>
        <p class="sub">Pantau status laporan sampahmu secara real-time.</p>
      </div>
      <a class="btn btn-primary" href="{{ route('warga.lapor') }}">+ Buat Laporan</a>
    </div>

    <div style="height:14px"></div>

    <div class="grid-3">
      <div class="card stat">
        <div>
          <div class="k">Laporan Pending</div>
          <div class="v">{{ $pending ?? 0 }}</div>
          <div class="sub">Menunggu diproses admin.</div>
        </div>
       
      </div>

      <div class="card stat">
        <div>
          <div class="k">Dijadwalkan</div>
          <div class="v">{{ $scheduled ?? 0 }}</div>
          <div class="sub">Sudah ada jadwal pick up.</div>
        </div>
       
      </div>

      <div class="card stat">
        <div>
          <div class="k">Selesai</div>
          <div class="v">{{ $completed ?? 0 }}</div>
          <div class="sub">Sudah ditangani petugas.</div>
        </div>
       
      </div>
    </div>

    <div style="height:16px"></div>

    <div class="card" style="padding:16px; display:flex; align-items:center; justify-content:space-between; gap:12px">
      <div>
        <div style="font-weight:900; font-size:18px">Butuh lapor cepat?</div>
        <div class="sub">Buat laporan baru agar segera diproses & dijadwalkan.</div>
      </div>
      <a class="btn btn-primary" href="{{ route('warga.lapor') }}">Buat Laporan Sekarang</a>
    </div>
  </div>
@endsection
