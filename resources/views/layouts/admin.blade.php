<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Admin — Glow Up Bandung')</title>

  @vite(['resources/css/app.css','resources/js/app.js'])
  @stack('styles')
</head>

<body class="gub-bg">
  <div class="gub-shell py-6 sm:py-10">
    @php
      $user = auth()->user();
      $name = $user?->name ?? 'Admin';
      $email = $user?->email ?? '';
      $nav = [
        ['label'=>'Dashboard','url'=>url('/admin/dashboard'),'active'=>request()->is('admin/dashboard*')],
        ['label'=>'Laporan','url'=>url('/admin/report'),'active'=>request()->is('admin/report*')],
        ['label'=>'Jadwal','url'=>url('/admin/schedule'),'active'=>request()->is('admin/schedule*')],
      ];
    @endphp

    <header class="gub-nav">
      <div class="gub-brand">
        <div class="gub-brand-badge">A</div>
        <div class="leading-tight">
          <div class="font-extrabold text-slate-900">Glow Up Bandung</div>
          <div class="text-xs text-slate-500">Admin Panel</div>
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
      @yield('content')
    </main>
  </div>

  @stack('scripts')
</body>
</html>
