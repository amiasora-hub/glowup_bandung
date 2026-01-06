@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Glow Up Bandung') }}</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
  <div class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md glass-card p-8">
      {{ $slot }}
    </div>
  </div>
</body>
</html>
