@extends('layouts.petugas')
@section('title','Jadwal Tugas')

@section('content')
  <div class="mb-6">
    <h1 class="text-3xl font-extrabold tracking-tight">Jadwal Pengangkutan</h1>
    <p class="text-slate-500 mt-1">Lihat lokasi & waktu pengangkutan. Tandai selesai setelah tugas beres.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @forelse($schedules as $s)
      <div class="glass glass-card">
        <div class="flex items-start justify-between gap-4">
          <div>
            <div class="text-xs text-slate-500 font-bold">LOKASI</div>
            <div class="text-lg font-extrabold leading-snug mt-1">
              {{ $s->pickup_location ?? '-' }}
            </div>
          </div>

          <x-status-badge :value="$s->status ?? 'pending'" />
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
          <div class="glass-strong rounded-2xl p-3 border border-white/60">
            <div class="text-slate-500 text-xs font-bold">Tanggal</div>
            <div class="font-extrabold mt-1">{{ $s->pickup_date ?? '-' }}</div>
          </div>
          <div class="glass-strong rounded-2xl p-3 border border-white/60">
            <div class="text-slate-500 text-xs font-bold">Waktu</div>
            <div class="font-extrabold mt-1">{{ $s->pickup_time ?? '-' }}</div>
          </div>
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
          <div class="text-xs text-slate-500">
            ID Jadwal: <span class="font-bold text-slate-700">#{{ $s->id }}</span>
          </div>

          @if(($s->status ?? '') !== 'selesai')
            <form method="POST" action="{{ route('petugas.jadwal.selesai', $s->id) }}">
              @csrf
              <button type="submit" class="glass-btn btn-primary">
                Tandai Selesai
              </button>
            </form>
          @else
            <span class="text-sm font-extrabold text-emerald-700">✅ Sudah selesai</span>
          @endif
        </div>
      </div>
    @empty
      <div class="glass glass-card lg:col-span-2 text-center text-slate-500 py-12">
        Belum ada jadwal tugas.
      </div>
    @endforelse
  </div>
@endsection
