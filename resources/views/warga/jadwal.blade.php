@extends('layouts.warga')
@section('title','Jadwal Pick Up')

@section('content')
<div class="card-glass" style="padding:22px">
  <div class="toolbar">
    <div>
      <h1 class="h1">Jadwal Pick Up Sampah</h1>
      <p class="sub">Jadwal pengangkutan yang disediakan untuk area Bandung.</p>
    </div>

    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
      <input class="input search" id="q" placeholder="Cari hari / jam / jenis..." />
      <select id="jenis" style="max-width:180px">
        <option value="">Semua Jenis</option>
        <option value="organik">Organik</option>
        <option value="anorganik">Anorganik</option>
        <option value="campuran">Campuran</option>
      </select>
    </div>
  </div>

  <div style="height:14px"></div>

  @php
    // FALLBACK jadwal sistem (kalau belum ada data dari DB/admin)
    $weekly = $weekly ?? [
      ['day'=>'Senin',  'time'=>'07:00 - 09:00', 'type'=>'Organik',    'zone'=>'Zona A'],
      ['day'=>'Selasa', 'time'=>'07:00 - 09:00', 'type'=>'Anorganik',  'zone'=>'Zona B'],
      ['day'=>'Rabu',   'time'=>'07:00 - 09:00', 'type'=>'Campuran',   'zone'=>'Zona C'],
      ['day'=>'Kamis',  'time'=>'13:00 - 15:00', 'type'=>'Organik',    'zone'=>'Zona A'],
      ['day'=>'Jumat',  'time'=>'13:00 - 15:00', 'type'=>'Anorganik',  'zone'=>'Zona B'],
      ['day'=>'Sabtu',  'time'=>'08:00 - 10:00', 'type'=>'Campuran',   'zone'=>'Zona C'],
      ['day'=>'Minggu', 'time'=>'08:00 - 10:00', 'type'=>'Organik',    'zone'=>'Zona A'],
    ];
  @endphp

  <div class="card" style="padding:14px">
    <div style="overflow:auto">
      <table class="table" id="tbl">
        <thead>
          <tr>
            <th style="width:140px">Hari</th>
            <th style="width:160px">Jam</th>
            <th style="width:160px">Jenis</th>
            <th>Zona</th>
            <th style="width:150px">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($weekly as $w)
            <tr>
              <td><b>{{ $w['day'] }}</b></td>
              <td class="muted">{{ $w['time'] }}</td>
              <td>{{ $w['type'] }}</td>
              <td class="muted">{{ $w['zone'] }}</td>
              <td><span class="badge scheduled">Tersedia</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:10px" class="alert info">
      Jadwal ini adalah jadwal layanan. Jadwal aktual per laporan akan muncul pada status <b>Dijadwalkan</b>.
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const q = document.getElementById('q');
  const jenis = document.getElementById('jenis');
  const tbl = document.getElementById('tbl');

  function apply(){
    const term = q.value.toLowerCase();
    const t = jenis.value.toLowerCase();
    [...tbl.querySelectorAll('tbody tr')].forEach(tr => {
      const text = tr.innerText.toLowerCase();
      const okTerm = text.includes(term);
      const okType = !t || text.includes(t);
      tr.style.display = (okTerm && okType) ? '' : 'none';
    });
  }

  q.addEventListener('input', apply);
  jenis.addEventListener('change', apply);
});
</script>
@endsection
