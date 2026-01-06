@extends('layouts.warga')
@section('title','Jadwal Pick Up')

@section('content')
@php
  /**
   * $weeklySchedule format yang diharapkan:
   * [
   *   ['day'=>'Senin', 'windows'=>[['08:00','10:00'], ['13:00','15:00']], 'type'=>'Organik', 'area'=>'Kota Bandung'],
   *   ...
   * ]
   *
   * Kalau controller belum ngirim, kita isi default biar halaman gak kosong.
   */
  $weeklySchedule = $weeklySchedule ?? [
    ['day'=>'Senin',  'windows'=>[['08:00','10:00'], ['13:00','15:00']], 'type'=>'Organik',     'area'=>'Kota Bandung', 'status'=>'Tersedia'],
    ['day'=>'Selasa', 'windows'=>[['08:00','10:00']],                  'type'=>'Anorganik',   'area'=>'Kota Bandung', 'status'=>'Tersedia'],
    ['day'=>'Rabu',   'windows'=>[['08:00','10:00'], ['14:00','16:00']], 'type'=>'Campuran',   'area'=>'Kota Bandung', 'status'=>'Tersedia'],
    ['day'=>'Kamis',  'windows'=>[['09:00','11:00']],                  'type'=>'Organik',     'area'=>'Kota Bandung', 'status'=>'Tersedia'],
    ['day'=>'Jumat',  'windows'=>[['08:00','10:00']],                  'type'=>'Anorganik',   'area'=>'Kota Bandung', 'status'=>'Tersedia'],
    ['day'=>'Sabtu',  'windows'=>[['08:00','11:00']],                  'type'=>'Semua Jenis', 'area'=>'Kota Bandung', 'status'=>'Tersedia'],
    ['day'=>'Minggu', 'windows'=>[['09:00','11:00']],                  'type'=>'Organik',     'area'=>'Kota Bandung', 'status'=>'Libur'],
  ];

  $activeType = request('type','Semua Jenis');

  $badgeClass = function($status){
    $s = strtolower((string)$status);
    if (str_contains($s,'libur')) return 'badge-gray';
    return 'badge-info';
  };

  $todayName = function(){
    // mapping hari Indonesia
    $map = [
      'Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu',
      'Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'
    ];
    return $map[date('l')] ?? date('l');
  };

  $today = $todayName();
@endphp

<div class="space-y-6">
  <div class="gub-card">
    <div class="gub-h2">Jadwal Pick Up Sampah</div>
    <div class="gub-muted mt-1">
      Ini jadwal rutin yang disediakan admin untuk warga. Pilih hari & jam sesuai slot yang tersedia.
    </div>

    <div class="mt-5 flex flex-col lg:flex-row lg:items-center gap-3">
      <div class="flex items-center gap-2 flex-wrap">
        <span class="btn-soft px-4 py-3">Filter</span>

        <a href="{{ url('/warga/jadwal') }}" class="btn-primary px-4 py-3">
          Hari ini ({{ $today }})
        </a>

        <form method="GET" action="{{ url('/warga/jadwal') }}">
          <select name="type" class="gub-select !py-3 !px-4 w-[220px]" onchange="this.form.submit()">
            <option {{ $activeType==='Semua Jenis' ? 'selected' : '' }}>Semua Jenis</option>
            <option {{ $activeType==='Organik' ? 'selected' : '' }}>Organik</option>
            <option {{ $activeType==='Anorganik' ? 'selected' : '' }}>Anorganik</option>
            <option {{ $activeType==='Campuran' ? 'selected' : '' }}>Campuran</option>
          </select>
        </form>
      </div>

      <div class="lg:ml-auto w-full lg:w-[420px]">
        <input id="q" class="gub-input" placeholder="Cari hari / area / jenis...">
      </div>
    </div>
  </div>

  {{-- Grid jadwal mingguan --}}
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5" id="scheduleGrid">
    @foreach($weeklySchedule as $s)
      @php
        $day = $s['day'] ?? '-';
        $type = $s['type'] ?? 'Semua Jenis';
        $area = $s['area'] ?? '—';
        $status = $s['status'] ?? 'Tersedia';
        $windows = $s['windows'] ?? [];
        $isToday = ($day === $today);

        if ($activeType !== 'Semua Jenis' && strtolower($type) !== strtolower($activeType)) {
          continue;
        }
      @endphp

      <div class="gub-card {{ $isToday ? 'ring-4 ring-blue-200/60' : '' }} schedule-card"
           data-search="{{ strtolower($day.' '.$type.' '.$area.' '.$status) }}">
        <div class="flex items-start justify-between gap-3">
          <div>
            <div class="text-xl font-black">{{ $day }}</div>
            <div class="text-slate-600 mt-1">{{ $area }}</div>
          </div>

          <span class="{{ $badgeClass($status) }}">
            {{ $status }}
          </span>
        </div>

        <div class="mt-4 flex flex-wrap gap-2">
          <span class="badge-gray">🗑️ {{ $type }}</span>
          @if($isToday)
            <span class="badge-info">⭐ Hari ini</span>
          @endif
        </div>

        <div class="mt-5">
          <div class="text-sm font-extrabold mb-2">Slot Jam</div>

          @if(strtolower($status)==='libur')
            <div class="text-slate-600 text-sm">Tidak ada pengangkutan di hari ini.</div>
          @else
            <div class="flex flex-col gap-2">
              @forelse($windows as $w)
                @php $start = $w[0] ?? '-'; $end = $w[1] ?? '-'; @endphp
                <div class="gub-glass px-4 py-3 rounded-2xl border border-white/60 flex items-center justify-between">
                  <div class="font-bold">🕒 {{ $start }} – {{ $end }}</div>
                  <a href="{{ url('/warga/lapor') }}" class="btn-soft px-4 py-2">
                    Buat Laporan
                  </a>
                </div>
              @empty
                <div class="text-slate-600 text-sm">Slot belum diatur admin.</div>
              @endforelse
            </div>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</div>

{{-- search filter client-side --}}
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const q = document.getElementById('q');
    const cards = document.querySelectorAll('.schedule-card');

    q.addEventListener('input', () => {
      const val = q.value.toLowerCase().trim();
      cards.forEach(c => {
        const hay = c.getAttribute('data-search') || '';
        c.style.display = hay.includes(val) ? '' : 'none';
      });
    });
  });
</script>
@endsection
