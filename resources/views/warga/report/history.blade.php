@extends('layouts.warga')
@section('title','Riwayat Laporan')

@section('content')
@php
  $reports = $reports ?? $data ?? collect();
  $statusMeta = function($s){
    $s = strtolower((string)$s);
    if (str_contains($s,'pending') || str_contains($s,'menunggu')) return ['Menunggu','badge-warn'];
    if (str_contains($s,'jadwal') || str_contains($s,'dijadwalkan')) return ['Dijadwalkan','badge-info'];
    if (str_contains($s,'angkut') || str_contains($s,'selesai')) return ['Selesai','badge-ok'];
    return [($s ?: '—'),'badge-gray'];
  };
@endphp

<div class="space-y-6">
  <div class="gub-card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <div class="gub-h2">Riwayat Laporan</div>
      <div class="gub-muted mt-1">Daftar laporan yang pernah kamu buat.</div>
    </div>
    <a href="{{ url('/warga/lapor') }}" class="btn-primary px-6 py-4">➕ Buat Laporan</a>
  </div>

  <div class="gub-table-wrap">
    <table class="gub-table">
      <thead>
        <tr>
          <th class="gub-th w-[90px]">ID</th>
          <th class="gub-th">Lokasi</th>
          <th class="gub-th w-[160px]">Jenis</th>
          <th class="gub-th w-[170px]">Status</th>
          <th class="gub-th w-[210px]">Tanggal</th>
        </tr>
      </thead>
      <tbody>
        @forelse($reports as $r)
          @php
            $loc = data_get($r,'location_address') ?: data_get($r,'location') ?: trim((data_get($r,'lat') && data_get($r,'lng')) ? (data_get($r,'lat').', '.data_get($r,'lng')) : '');
            $jenis = data_get($r,'waste_type') ?: data_get($r,'jenis') ?: '-';
            $st = data_get($r,'status') ?: data_get($r,'state') ?: '-';
            [$label,$cls] = $statusMeta($st);
            $tgl = data_get($r,'created_at') ?: data_get($r,'tanggal') ?: '-';
          @endphp
          <tr class="hover:bg-white/30 transition">
            <td class="gub-td font-extrabold">{{ data_get($r,'id','-') }}</td>
            <td class="gub-td text-slate-800">
              <div class="font-semibold">{{ $loc ?: '—' }}</div>
            </td>
            <td class="gub-td">{{ ucfirst($jenis) }}</td>
            <td class="gub-td">
              <span class="{{ $cls }}">{{ $label }}</span>
            </td>
            <td class="gub-td text-slate-700">{{ $tgl }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="gub-td">
              <div class="py-10 text-center text-slate-600">
                <div class="text-2xl font-black">Belum ada laporan</div>
                <div class="mt-2">Buat laporan pertama kamu lewat tombol “Buat Laporan”.</div>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
