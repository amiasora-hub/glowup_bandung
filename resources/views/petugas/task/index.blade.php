@extends('layouts.petugas')
@section('title','Jadwal Tugas')

@section('content')
  <div class="toolbar">
    <div>
      <h1 class="h1">Jadwal Pengumpulan Hari Ini</h1>
      <p class="sub">Daftar tugas pengangkutan yang ditugaskan kepada Anda.</p>
    </div>

    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
      <input class="input search" id="q" placeholder="Cari lokasi / tanggal / jenis..." />
      <select id="st" style="max-width:180px">
        <option value="">Semua Status</option>
        <option value="scheduled">Aktif</option>
        <option value="completed">Selesai</option>
      </select>
    </div>
  </div>

  <div style="height:14px"></div>

  <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:14px" class="task-grid">
    @forelse($schedules as $s)
      @php
        $isDone = $s->status === 'completed';
        $badge = $isDone ? 'completed' : 'scheduled';
      @endphp

      <div class="card" style="padding:14px" data-status="{{ $s->status }}">
        <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start">
          <div>
            <div style="font-weight:900; font-size:16px">{{ $s->pickup_location }}</div>
            <div class="sub">Laporan: #{{ $s->report_id }}</div>
          </div>
          <span class="badge {{ $badge }}">{{ $isDone ? 'Selesai' : 'Aktif' }}</span>
        </div>

        <div style="height:10px"></div>

        <div class="card-glass" style="padding:12px; display:grid; gap:8px">
          <div class="sub">Tanggal</div>
          <div style="font-weight:900">{{ $s->pickup_date }}</div>

          <div class="sub">Waktu</div>
          <div style="font-weight:900">{{ $s->pickup_time }}</div>

          <div class="sub">Jenis Sampah</div>
          <div style="font-weight:900">{{ ucfirst($s->report->waste_type ?? '-') }}</div>
        </div>

        <div style="height:12px"></div>

        <div style="display:flex; gap:10px; align-items:center; justify-content:space-between">
          <a class="btn btn-soft" target="_blank"
             href="https://www.google.com/maps?q={{ $s->report->latitude ?? '' }},{{ $s->report->longitude ?? '' }}">
            Lihat Maps
          </a>

          @if(!$isDone)
            <form method="POST" action="{{ route('petugas.jadwal.selesai', $s->id) }}">
              @csrf
              <button class="btn btn-primary" type="submit">Tandai Selesai</button>
            </form>
          @else
            <span class="badge completed">Sudah selesai</span>
          @endif
        </div>
      </div>
    @empty
      <div class="alert info" style="grid-column:1/-1">Belum ada jadwal tugas untuk petugas.</div>
    @endforelse
  </div>

<script>
(function(){
  const mq = window.matchMedia("(max-width: 1100px)");
  function apply(){
    const grid = document.querySelector(".task-grid");
    if(!grid) return;
    if(window.matchMedia("(max-width: 800px)").matches) grid.style.gridTemplateColumns = "1fr";
    else if(mq.matches) grid.style.gridTemplateColumns = "1fr 1fr";
    else grid.style.gridTemplateColumns = "repeat(3, 1fr)";
  }
  window.addEventListener("resize", apply);
  apply();
})();

document.addEventListener('DOMContentLoaded', () => {
  const q = document.getElementById('q');
  const st = document.getElementById('st');
  const cards = [...document.querySelectorAll('[data-status]')];

  function apply(){
    const term = (q.value || '').toLowerCase();
    const status = (st.value || '').toLowerCase();

    cards.forEach(c => {
      const okTerm = c.innerText.toLowerCase().includes(term);
      const okSt = !status || c.dataset.status === status;
      c.style.display = (okTerm && okSt) ? '' : 'none';
    });
  }

  q.addEventListener('input', apply);
  st.addEventListener('change', apply);
});
</script>
@endsection
