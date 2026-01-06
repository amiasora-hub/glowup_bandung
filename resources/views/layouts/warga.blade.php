<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Glow Up Bandung')</title>

  @vite(['resources/css/app.css','resources/js/app.js'])
  @stack('styles')
</head>

<body class="gub-bg">
  <div class="gub-shell py-6 sm:py-10">
    @php
      $user = auth()->user();
      $name = $user?->name ?? 'Pengguna';
      $email = $user?->email ?? '';
      $nav = [
        ['label'=>'Beranda','url'=>url('/warga/dashboard'),'active'=>request()->is('warga/dashboard*')],
        ['label'=>'Lapor','url'=>url('/warga/lapor'),'active'=>request()->is('warga/lapor*') || request()->is('warga/report/create*')],
        ['label'=>'Riwayat','url'=>url('/warga/riwayat'),'active'=>request()->is('warga/riwayat*') || request()->is('warga/report/history*')],
        ['label'=>'Jadwal','url'=>url('/warga/jadwal'),'active'=>request()->is('warga/jadwal*') || request()->is('warga/report/jadwal*')],
        ['label'=>'Notifikasi','url'=>url('/warga/notifikasi'),'active'=>request()->is('warga/notifikasi*')],
      ];
    @endphp

    <header class="gub-nav">
      <div class="gub-brand">
        <div class="gub-brand-badge">G</div>
        <div class="leading-tight">
          <div class="font-extrabold text-slate-900">Glow Up Bandung</div>
          <div class="text-xs text-slate-500">Portal Warga</div>
        </div>
      </div>

      <nav class="gub-navlinks">
        @foreach($nav as $item)
          <a href="{{ $item['url'] }}" class="gub-link {{ $item['active'] ? 'gub-link-active' : '' }}">
            {{ $item['label'] }}
          </a>
        @endforeach
      </nav>

      <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
          <div class="font-extrabold leading-tight text-slate-900">{{ $name }}</div>
          <div class="text-xs text-slate-500">{{ $email }}</div>
        </div>

        <form method="POST" action="{{ url('/logout') }}">
          @csrf
          <button type="submit" class="btn-danger px-5 py-3">Logout</button>
        </form>
      </div>
    </header>

    <main class="mt-8">
      @if (session('success'))
        <div class="gub-card-sm border border-emerald-200/60 bg-emerald-50/60 text-emerald-800 mb-6">
          <div class="font-bold">✅ {{ session('success') }}</div>
        </div>
      @endif

      @if (session('error'))
        <div class="gub-card-sm border border-rose-200/60 bg-rose-50/60 text-rose-800 mb-6">
          <div class="font-bold">⚠️ {{ session('error') }}</div>
        </div>
      @endif

      @yield('content')
    </main>

    <footer class="mt-10 text-center text-xs text-slate-500">
      © {{ date('Y') }} Glow Up Bandung
    </footer>
  </div>

  @stack('scripts')
</body>
</html>
