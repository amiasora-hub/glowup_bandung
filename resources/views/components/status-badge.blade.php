@props(['status' => 'pending'])

@php
  $s = strtolower((string) $status);

  $cls = 'gub-badge ';
  if (in_array($s, ['pending', 'menunggu'])) $cls .= 'gub-badge-pending';
  elseif (in_array($s, ['dijadwalkan', 'scheduled'])) $cls .= 'gub-badge-scheduled';
  elseif (in_array($s, ['proses', 'diproses', 'process'])) $cls .= 'gub-badge-process';
  elseif (in_array($s, ['selesai', 'done', 'completed'])) $cls .= 'gub-badge-done';
  else $cls .= 'gub-badge-scheduled';

  $label = ucfirst($s);
@endphp

<span class="{{ $cls }}">
  {{ $label }}
</span>
