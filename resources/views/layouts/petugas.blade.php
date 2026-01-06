<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Petugas - Glow Up Bandung')</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  @stack('head')
</head>
<body>
  <div class="container">
    <div class="shell">
      <aside class="glass sidebar">
        <div class="side-title">
          <div class="dot">P</div>
          <div>
            <div style="font-weight:900">Glow Up Bandung</div>
            <div style="color:var(--muted);font-size:13px;margin-top:-2px">Portal Petugas</div>
          </div>
        </div>

        <div class="side-links">
          <a class="{{ request()->routeIs('petugas.dashboard') ? 'active':'' }}" href="{{ route('petugas.dashboard') }}">Dashboard</a>
          <a class="{{ request()->routeIs('petugas.jadwal') ? 'active':'' }}" href="{{ route('petugas.jadwal') }}">Jadwal Tugas</a>
          <a class="{{ request()->routeIs('profile.edit') ? 'active':'' }}" href="{{ route('profile.edit') }}">Profil</a>
        </div>

        <div style="margin-top:14px" class="card-glass">
          <div style="padding:12px 12px; display:flex; justify-content:space-between; align-items:center; gap:10px">
            <div>
              <div style="font-weight:900">{{ auth()->user()->name }}</div>
              <div style="color:var(--muted); font-size:13px">{{ auth()->user()->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-danger" type="submit">Logout</button>
            </form>
          </div>
        </div>
      </aside>

      <main class="glass section">
        @yield('content')
        <div class="footer">© {{ date('Y') }} Glow Up Bandung</div>
      </main>
    </div>
  </div>

  @stack('scripts')
</body>
</html>
