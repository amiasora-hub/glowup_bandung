@extends('layouts.warga')
@section('title','Lapor Sampah')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
@php
  // biar nggak error kalau controller belum ngirim apa-apa
@endphp

<div class="space-y-6">
  <div class="gub-card">
    <div class="gub-h2">Laporkan Sampah</div>
    <div class="gub-muted mt-1">Pilih lokasi di peta, isi detail, lalu kirim laporan.</div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- MAP --}}
    <div class="lg:col-span-2 gub-card p-0 overflow-hidden">
      <div class="px-6 pt-6 pb-4 flex items-center justify-between gap-4">
        <div>
          <div class="font-extrabold text-slate-900">Pilih Lokasi</div>
          <div class="text-sm text-slate-600">Klik peta untuk pasang pin. Bisa juga pakai lokasi kamu.</div>
        </div>
        <button type="button" id="btnMyLocation" class="btn-soft px-5 py-3">
          📍 Gunakan lokasi saya
        </button>
      </div>

      <div id="map" class="h-[520px] w-full"></div>

      <div class="px-6 py-5 bg-white/30 border-t border-white/50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
          <div class="text-sm">
            <span class="font-bold">Koordinat terpilih:</span>
            <span id="pickedCoords" class="text-slate-700">-</span>
          </div>
          <div class="text-xs text-slate-600">
            Kalau mau, kamu tetap bisa isi alamat manual di form.
          </div>
        </div>
      </div>
    </div>

    {{-- FORM --}}
    <div class="gub-card">
      <form method="POST" action="{{ route('warga.lapor.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
          <label class="block text-sm font-extrabold mb-2">Lokasi Sampah (Alamat / Patokan)</label>
          <input type="text" id="location_address" name="location_address"
                 value="{{ old('location_address') }}"
                 class="gub-input"
                 placeholder="Contoh: Depan minimarket, Jl. ...">
          <div class="text-xs text-slate-600 mt-2">Klik peta untuk mengisi otomatis (kalau bisa terdeteksi).</div>
        </div>

        {{-- hidden koordinat (biar nggak ganggu UI) --}}
        <input type="hidden" id="lat" name="lat" value="{{ old('lat') }}">
        <input type="hidden" id="lng" name="lng" value="{{ old('lng') }}">

        <div>
          <label class="block text-sm font-extrabold mb-2">Jenis Sampah</label>
          <select name="waste_type" class="gub-select" required>
            <option value="">Pilih jenis sampah</option>
            @foreach (['organik','anorganik','plastik','kertas','kaca','logam','elektronik','campuran'] as $t)
              <option value="{{ $t }}" @selected(old('waste_type')===$t)>{{ ucfirst($t) }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-sm font-extrabold mb-2">Upload Foto (opsional)</label>
          <input type="file" name="photo" accept="image/*" class="gub-input py-2">
          <div class="text-xs text-slate-600 mt-2">Boleh kosong. Kalau ada foto, admin/petugas lebih cepat paham.</div>
        </div>

        <div>
          <label class="block text-sm font-extrabold mb-2">Deskripsi</label>
          <textarea name="description" rows="5" class="gub-textarea"
            placeholder="Jelaskan kondisi sampah, perkiraan volume, dll.">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn-primary w-full py-4 text-base">
          Kirim Laporan
        </button>

        @if ($errors->any())
          <div class="gub-card-sm border border-rose-200/60 bg-rose-50/60 text-rose-800">
            <div class="font-extrabold mb-2">Validasi gagal:</div>
            <ul class="list-disc pl-5 text-sm space-y-1">
              @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const bandung = [-6.914744, 107.609810];
      const map = L.map('map', { scrollWheelZoom: true }).setView(bandung, 13);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      // Fix icon path (biar marker nggak "hilang" di beberapa setup)
      const icon = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
      });

      let marker = L.marker(bandung, { icon }).addTo(map);

      const elAddr = document.getElementById('location_address');
      const elLat = document.getElementById('lat');
      const elLng = document.getElementById('lng');
      const elPicked = document.getElementById('pickedCoords');

      function setPoint(lat, lng, doReverse = true){
        marker.setLatLng([lat, lng]);
        elLat.value = lat.toFixed(6);
        elLng.value = lng.toFixed(6);
        elPicked.textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

        if (doReverse){
          // reverse geocode (kalau gagal, gapapa)
          fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
            .then(r => r.json())
            .then(d => {
              if (d && d.display_name && !elAddr.value) elAddr.value = d.display_name;
            })
            .catch(()=>{});
        }
      }

      // init
      setPoint(bandung[0], bandung[1], false);

      map.on('click', (e) => {
        elAddr.value = ''; // biar terisi dari reverse
        setPoint(e.latlng.lat, e.latlng.lng, true);
      });

      document.getElementById('btnMyLocation').addEventListener('click', () => {
        if (!navigator.geolocation){
          alert('Browser kamu tidak mendukung GPS.');
          return;
        }
        navigator.geolocation.getCurrentPosition(
          (pos) => {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            elAddr.value = '';
            map.setView([lat, lng], 16);
            setPoint(lat, lng, true);
          },
          () => alert('Gagal mengambil lokasi. Pastikan izin lokasi diaktifkan.'),
          { enableHighAccuracy: true, timeout: 10000 }
        );
      });
    });
  </script>
@endpush
