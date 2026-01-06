@extends('layouts.admin')
@section('title','Detail Laporan')

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    #map{height:320px;border-radius:16px;overflow:hidden}
  </style>
@endpush

@section('content')
  <div class="toolbar">
    <div>
      <h1 class="h1">Detail Laporan</h1>
      <p class="sub">Verifikasi data laporan & buat jadwal pengangkutan.</p>
    </div>
    <a class="btn btn-soft" href="{{ route('admin.laporan') }}">← Kembali</a>
  </div>

  <div style="height:14px"></div>

  @php
    $st = $report->status;
    $statusText = $st==='pending' ? 'Menunggu' : ($st==='scheduled' ? 'Dijadwalkan' : 'Selesai');
  @endphp

  <div class="grid-3">
    <div class="card" style="padding:14px; grid-column: span 2">
      <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start">
        <div>
          <div style="font-weight:900; font-size:18px">Informasi Laporan</div>
          <div class="sub">ID: #{{ $report->id }}</div>
        </div>
        <span class="badge {{ $st }}">{{ $statusText }}</span>
      </div>

      <div style="height:10px"></div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px">
        <div class="card-glass" style="padding:12px">
          <div class="sub">Pelapor</div>
          <div style="font-weight:900">{{ $report->user->name ?? '-' }}</div>
          <div class="sub">{{ $report->user->email ?? '-' }}</div>
        </div>
        <div class="card-glass" style="padding:12px">
          <div class="sub">Jenis Sampah</div>
          <div style="font-weight:900">{{ ucfirst($report->waste_type) }}</div>
          <div class="sub">Tanggal: {{ $report->created_at }}</div>
        </div>
      </div>

      <div style="height:10px"></div>

      <div class="card-glass" style="padding:12px">
        <div class="sub">Lokasi</div>
        <div style="font-weight:900">{{ $report->location_address }}</div>
        <div class="sub">Koordinat: {{ $report->latitude ?? '-' }}, {{ $report->longitude ?? '-' }}</div>
      </div>

      <div style="height:10px"></div>

      <div class="card-glass" style="padding:12px">
        <div class="sub">Deskripsi</div>
        <div style="font-weight:700">{{ $report->description ?? '-' }}</div>
      </div>

      <div style="height:12px"></div>

      <div class="toolbar">
        @if($report->status === 'pending')
          <a class="btn btn-primary" href="{{ route('admin.jadwal.create', $report->id) }}">Atur Jadwal Pengangkutan</a>
        @else
          <div class="alert ok" style="flex:1">Laporan sudah dijadwalkan / selesai.</div>
        @endif
      </div>
    </div>

    <div class="card" style="padding:14px">
      <div style="font-weight:900; font-size:18px">Foto & Lokasi</div>
      <div style="height:10px"></div>

      @if($report->photo_path)
        <div class="card-glass" style="padding:10px">
          <img src="{{ asset('storage/'.$report->photo_path) }}" alt="Foto sampah" style="border-radius:14px">
        </div>
        <div style="height:10px"></div>
      @endif

      <div id="map"></div>
      <div style="height:10px"></div>

      <a class="btn btn-soft" target="_blank"
         href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}">
        Buka di Google Maps
      </a>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const lat = {{ $report->latitude ?? -6.9175 }};
  const lng = {{ $report->longitude ?? 107.6191 }};
  const map = L.map('map').setView([lat,lng], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
  L.marker([lat,lng]).addTo(map);
</script>
@endpush
