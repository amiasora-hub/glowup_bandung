<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Glow Up Bandung')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  @stack('head')
</head>
<body>
  <div class="container">
    <header class="glass topbar">
      <div class="brand">
        <div class="logo">G</div>
        <div>
          <div class="name">Glow Up Bandung</div>
          <div class="meta">Portal Warga</div>
        </div>
      </div>

      <nav class="nav">
        <a class="{{ request()->routeIs('warga.dashboard') ? 'active':'' }}" href="{{ route('warga.dashboard') }}">Beranda</a>
        <a class="{{ request()->routeIs('warga.lapor') ? 'active':'' }}" href="{{ route('warga.lapor') }}">Lapor Sampah</a>
        <a class="{{ request()->routeIs('warga.riwayat') ? 'active':'' }}" href="{{ route('warga.riwayat') }}">Riwayat</a>
        <a class="{{ request()->routeIs('warga.jadwal') ? 'active':'' }}" href="{{ route('warga.jadwal') }}">Pick Up</a>
        <a class="{{ request()->routeIs('warga.notifikasi') ? 'active':'' }}" href="{{ route('warga.notifikasi') }}">Notifikasi</a>
      </nav>

      <div class="userbox">
        <div class="who">
          <div class="role">{{ auth()->user()->name }}</div>
          <div class="mail">{{ auth()->user()->email }}</div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-danger" type="submit">Logout</button>
        </form>
      </div>
    </header>

    <main style="margin-top:18px">
      @yield('content')
      <div class="footer">© {{ date('Y') }} Glow Up Bandung</div>
    </main>
  </div>

  @stack('scripts')
</body>
</html>
