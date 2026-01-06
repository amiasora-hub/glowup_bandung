@php
  $user = auth()->user();
  $role = $user->role ?? 'guest';

  $items = match($role){
    'admin' => [
      ['label'=>'Dashboard', 'route'=>'admin.dashboard'],
      ['label'=>'Laporan',   'route'=>'admin.laporan'],
    ],
    'petugas' => [
      ['label'=>'Dashboard', 'route'=>'petugas.dashboard'],
      ['label'=>'Jadwal',    'route'=>'petugas.jadwal'],
    ],
    default => [
      ['label'=>'Beranda',    'route'=>'warga.dashboard'],
      ['label'=>'Lapor',      'route'=>'warga.lapor'],
      ['label'=>'Riwayat',    'route'=>'warga.riwayat'],
      ['label'=>'Jadwal',     'route'=>'warga.jadwal'],
      ['label'=>'Notifikasi', 'route'=>'warga.notifikasi'],
    ],
  };

  $brandHref = match($role){
    'admin' => route('admin.dashboard'),
    'petugas' => route('petugas.dashboard'),
    default => route('warga.dashboard'),
  };
@endphp

<header class="glass-nav">
  <div class="max-w-7xl mx-auto px-4">
    <div class="h-16 flex items-center justify-between gap-4">
      <a href="{{ $brandHref }}" class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-2xl bg-glow-600 text-white flex items-center justify-center font-extrabold shadow-glass">G</div>
        <div class="leading-tight">
          <div class="font-extrabold">Glow Up Bandung</div>
          <div class="text-xs text-slate-500">Lapor • Angkut • Bersih</div>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-2">
        @foreach($items as $it)
          @php $active = request()->routeIs($it['route']); @endphp
          <a href="{{ route($it['route']) }}"
             class="nav-pill {{ $active ? 'nav-pill-active' : '' }}">
            {{ $it['label'] }}
          </a>
        @endforeach
      </nav>

      <div class="flex items-center gap-3">
        <div class="hidden sm:block text-right">
          <div class="text-sm font-bold">{{ $user->name ?? 'User' }}</div>
          <div class="text-xs text-slate-500">{{ $user->email ?? '' }}</div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn-ghost px-4 py-2 rounded-2xl text-sm font-bold text-red-600">
            Logout
          </button>
        </form>
      </div>
    </div>

    {{-- mobile nav --}}
    <div class="md:hidden pb-3 flex flex-wrap gap-2">
      @foreach($items as $it)
        @php $active = request()->routeIs($it['route']); @endphp
        <a href="{{ route($it['route']) }}"
           class="nav-pill {{ $active ? 'nav-pill-active' : '' }}">
          {{ $it['label'] }}
        </a>
      @endforeach
    </div>
  </div>
</header>
