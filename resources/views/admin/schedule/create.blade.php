@extends('layouts.admin')

@section('content')
<h1>Buat Jadwal Pengangkutan (Report #{{ $report->id }})</h1>

@if ($errors->any())
  <ul>
    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
  </ul>
@endif

<form method="POST" action="{{ route('admin.jadwal.store', $report->id) }}">
  @csrf

  <label>Petugas</label>
  <select name="officer_id" required>
    <option value="">-- pilih petugas --</option>
    @foreach($officers as $o)
      <option value="{{ $o->id }}">{{ $o->name }}</option>
    @endforeach
  </select>

  <label>Tanggal</label>
  <input type="date" name="pickup_date" required>

  <label>Waktu</label>
  <input type="time" name="pickup_time" required>

  <label>Lokasi Pengangkutan</label>
  <input type="text" name="pickup_location" value="{{ $report->location_address }}" required>

  <button type="submit">Simpan Jadwal</button>
</form>
@endsection
