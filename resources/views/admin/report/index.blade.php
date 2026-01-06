@extends('layouts.admin')
@section('title','Kelola Laporan')

@section('content')
<section class="gub-glass gub-card p-7">
  <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
    <div>
      <h1 class="text-4xl font-black tracking-tight text-slate-900">Kelola Laporan</h1>
      <p class="mt-2 text-slate-600">Daftar laporan warga yang masuk dan siap dijadwalkan.</p>
    </div>
    <a class="gub-btn" href="{{ url('/admin/jadwal') }}">Buka Jadwal</a>
  </div>

  @if (session('success'))
    <div class="mt-5 gub-glass gub-card p-4" style="border-color: rgba(16,185,129,.25);">
      <div class="font-extrabold" style="color: rgb(4,120,87);">✅ {{ session('success') }}</div>
    </div>
  @endif

  <div class="mt-6 gub-glass gub-card overflow-hidden">
    <div class="overflow-x-auto">
      <table class="gub-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Warga</th>
            <th>Lokasi</th>
            <th>Jenis</th>
            <th>Status</th>
            <th class="text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $r)
            <tr>
              <td class="font-extrabold text-slate-900">#{{ $r->id }}</td>
              <td>{{ $r->warga->name ?? '-' }}</td>
              <td class="max-w-[380px] truncate">{{ $r->location_address }}</td>
              <td class="font-bold">{{ ucfirst($r->waste_type) }}</td>
              <td><x-status-badge :status="$r->status" /></td>
              <td class="text-right">
                <a class="gub-btn" href="{{ route('admin.laporan.show', $r->id) }}">Detail</a>
                @if($r->status === 'pending')
                  <a class="gub-btn gub-btn-primary ml-2" href="{{ route('admin.jadwal.create', $r->id) }}">Buat Jadwal</a>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-10 text-slate-600">
                Belum ada laporan masuk.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection
