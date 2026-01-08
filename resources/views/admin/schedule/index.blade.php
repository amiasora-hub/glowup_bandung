@extends('layouts.admin')

@section('content')
  <div class="card-glass" style="padding:18px">
    <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-end;flex-wrap:wrap">
      <div>
        <h1 style="font-size:24px;font-weight:900;margin:0 0 6px">Jadwal Pengangkutan</h1>
        <p class="muted" style="margin:0">Admin dapat memonitor, mengubah, dan menghapus jadwal pickup.</p>
      </div>

      <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <input class="input" name="search" value="{{ request('search') }}" placeholder="Cari lokasi / pelapor..." />
        <select class="input" name="status">
          <option value="">Semua Status</option>
          <option value="scheduled" @selected(request('status')==='scheduled')>Dijadwalkan</option>
          <option value="completed" @selected(request('status')==='completed')>Selesai</option>
        </select>
        <button class="btn" type="submit">Filter</button>
      </form>
    </div>

    <div style="margin-top:14px;overflow:auto">
      <table class="tbl" style="min-width:980px">
        <thead>
          <tr>
            <th style="width:90px">ID</th>
            <th style="width:120px">Tanggal</th>
            <th style="width:110px">Jam</th>
            <th>Lokasi Pickup</th>
            <th style="width:180px">Pelapor</th>
            <th style="width:160px">Petugas</th>
            <th style="width:130px">Status</th>
            <th style="width:150px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($schedules as $s)
            <tr>
              <td><b>#{{ $s->id }}</b><div class="muted" style="font-size:12px">Rpt #{{ $s->report_id }}</div></td>
              <td class="muted">{{ \Carbon\Carbon::parse($s->pickup_date)->format('d M Y') }}</td>
              <td class="muted">{{ substr($s->pickup_time,0,5) }}</td>
              <td>
                {{ $s->pickup_location }}
                <div class="muted" style="font-size:12px">{{ $s->report->location_address ?? '' }}</div>
              </td>
              <td class="muted">{{ $s->report->user->name ?? '-' }}</td>
              <td class="muted">{{ $s->officer->name ?? '-' }}</td>
              <td>
                <span class="badge {{ $s->status }}">
                  {{ $s->status === 'scheduled' ? 'Dijadwalkan' : 'Selesai' }}
                </span>
              </td>
              <td style="display:flex;gap:8px;align-items:center">
                <a class="btn" href="{{ route('admin.jadwal.edit', $s->id) }}">Edit</a>
                <form method="POST" action="{{ route('admin.jadwal.destroy', $s->id) }}" onsubmit="return confirm('Hapus jadwal ini?');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="muted">Belum ada jadwal.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:14px">
      {{ $schedules->links() }}
    </div>
  </div>
@endsection
