@extends('layouts.warga')
@section('title','Riwayat Laporan')

@section('content')
<div class="card-glass" style="padding:22px">
  <div class="toolbar">
    <div>
      <h1 class="h1">Riwayat Laporan</h1>
      <p class="sub">Daftar laporan yang pernah kamu buat.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('warga.lapor') }}">+ Buat Laporan Baru</a>
  </div>

  <div style="height:14px"></div>

  <div class="grid-3">
    <div class="card stat">
      <div>
        <div class="k">Total Laporan</div>
        <div class="v">{{ $total ?? ($reports->count() ?? 0) }}</div>
      </div>
    </div>
    <div class="card stat">
      <div>
        <div class="k">Pending</div>
        <div class="v">{{ $pending ?? 0 }}</div>
      </div>
    </div>
    <div class="card stat">
      <div>
        <div class="k">Selesai</div>
        <div class="v">{{ $completed ?? 0 }}</div>
      </div>
    </div>
  </div>

  <div style="height:14px"></div>

  <div class="card" style="padding:14px">
    <div class="toolbar" style="margin-bottom:10px">
      <div style="font-weight:900">Daftar Laporan</div>
      <input class="input search" id="q" placeholder="Cari lokasi / jenis / status..." />
    </div>

    <div style="overflow:auto">
      <table class="table" id="tbl">
        <thead>
          <tr>
            <th style="width:70px">ID</th>
            <th>Lokasi</th>
            <th style="width:140px">Jenis</th>
            <th style="width:140px">Status</th>
            <th style="width:190px">Tanggal</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $r)
            <tr>
              <td><b>#{{ $r->id }}</b></td>
              <td class="muted">{{ $r->location_address ?? ($r->latitude.','.$r->longitude) }}</td>
              <td>{{ ucfirst($r->waste_type) }}</td>
              <td>
                @php $st = $r->status; @endphp
                <span class="badge {{ $st }}">
                  {{ $st === 'pending' ? 'Menunggu' : ($st === 'scheduled' ? 'Dijadwalkan' : 'Selesai') }}
                </span>
              </td>
              <td class="muted">{{ $r->created_at }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="muted">Belum ada laporan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  // client-side filter sederhana biar terasa "rapih & modern"
  document.addEventListener('DOMContentLoaded', () => {
    const q = document.getElementById('q');
    const tbl = document.getElementById('tbl');
    q.addEventListener('input', () => {
      const term = q.value.toLowerCase();
      [...tbl.querySelectorAll('tbody tr')].forEach(tr => {
        tr.style.display = tr.innerText.toLowerCase().includes(term) ? '' : 'none';
      });
    });
  });
</script>
@endsection
