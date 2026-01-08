@extends('layouts.admin')

@section('content')
  <div class="card-glass" style="padding:18px;max-width:980px">
    <h1 style="font-size:22px;font-weight:900;margin:0 0 6px">Edit Jadwal</h1>
    <p class="muted" style="margin:0 0 14px">
      Laporan #{{ $schedule->report_id }} — Pelapor: {{ $schedule->report->user->name ?? '-' }}
    </p>

    @if ($errors->any())
      <div class="card-glass" style="padding:12px;border:1px solid rgba(255,0,0,.2);margin-bottom:12px">
        <b>Validasi gagal:</b>
        <ul style="margin:8px 0 0;padding-left:18px">
          @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.jadwal.update', $schedule->id) }}" style="display:grid;gap:12px">
      @csrf
      @method('PUT')

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div>
          <label class="muted">Tanggal Pickup</label>
          <input class="input" type="date" name="pickup_date" value="{{ old('pickup_date', $schedule->pickup_date) }}" required>
        </div>
        <div>
          <label class="muted">Jam Pickup</label>
          <input class="input" type="time" name="pickup_time" value="{{ old('pickup_time', substr($schedule->pickup_time,0,5)) }}" required>
        </div>
      </div>

      <div>
        <label class="muted">Lokasi Pickup</label>
        <input class="input" name="pickup_location" value="{{ old('pickup_location', $schedule->pickup_location) }}" required>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div>
          <label class="muted">Assign Petugas</label>
          <select class="input" name="officer_id" required>
            @foreach($officers as $o)
              <option value="{{ $o->id }}" @selected(old('officer_id', $schedule->officer_id)==$o->id)>{{ $o->name }} ({{ $o->email }})</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="muted">Status Jadwal</label>
          <select class="input" name="status" required>
            <option value="scheduled" @selected(old('status', $schedule->status)==='scheduled')>Dijadwalkan</option>
            <option value="completed" @selected(old('status', $schedule->status)==='completed')>Selesai</option>
          </select>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px">
        <a class="btn" href="{{ route('admin.jadwal') }}">Batal</a>
        <button class="btn" type="submit">Simpan Perubahan</button>
      </div>
    </form>
  </div>
@endsection
