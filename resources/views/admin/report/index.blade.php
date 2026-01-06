@extends('layouts.admin')
@section('title','Laporan Masuk')

@section('content')
  <div class="toolbar">
    <div>
      <h1 class="h1">Laporan Masuk</h1>
      <p class="sub">Daftar laporan dari warga. Buka detail untuk verifikasi & buat jadwal.</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
      <input class="input search" id="q" placeholder="Cari nama/lokasi/jenis..." />
      <select id="st" style="max-width:180px">
        <option value="">Semua Status</option>
        <option value="pending">Menunggu</option>
        <option value="scheduled">Dijadwalkan</option>
        <option value="completed">Selesai</option>
      </select>
    </div>
  </div>

  <div style="height:14px"></div>

  <div class="card" style="padding:14px">
    <div style="overflow:auto">
      <table class="table" id="tbl">
        <thead>
          <tr>
            <th style="width:70px">ID</th>
            <th>Pelapor</th>
            <th>Lokasi</th>
            <th style="width:140px">Jenis</th>
            <th style="width:160px">Status</th>
            <th style="width:190px">Tanggal</th>
            <th style="width:120px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $r)
            <tr data-status="{{ $r->status }}">
              <td><b>#{{ $r->id }}</b></td>
              <td class="muted">{{ $r->user->name ?? '-' }}</td>
              <td class="muted">{{ $r->location_address }}</td>
              <td>{{ ucfirst($r->waste_type) }}</td>
              <td>
                <span class="badge {{ $r->status }}">
                  {{ $r->status === 'pending' ? 'Menunggu' : ($r->status === 'scheduled' ? 'Dijadwalkan' : 'Selesai') }}
                </span>
              </td>
              <td class="muted">{{ $r->created_at }}</td>
              <td>
                <a class="btn btn-soft" href="{{ route('admin.laporan.show',$r->id) }}">Detail</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="muted">Belum ada laporan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const q = document.getElementById('q');
  const st = document.getElementById('st');
  const tbl = document.getElementById('tbl');

  function apply(){
    const term = (q.value || '').toLowerCase();
    const s = (st.value || '').toLowerCase();
    [...tbl.querySelectorAll('tbody tr')].forEach(tr => {
      const okTerm = tr.innerText.toLowerCase().includes(term);
      const okSt = !s || tr.dataset.status === s;
      tr.style.display = (okTerm && okSt) ? '' : 'none';
    });
  }

  q.addEventListener('input', apply);
  st.addEventListener('change', apply);
});
</script>
@endsection
