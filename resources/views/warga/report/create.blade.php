@extends('layouts.warga')
@section('title','Lapor Sampah')

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    #map{height:560px;border-radius:16px; overflow:hidden}
    .mapbox{padding:14px}
    .mini{font-size:12px;color:var(--muted)}
  </style>
@endpush

@section('content')
<div class="card-glass" style="padding:22px">
  <div style="margin-bottom:14px">
    <h1 class="h1">Laporkan Sampah</h1>
    <p class="sub">Bantu menjaga kebersihan Bandung dengan melaporkan tumpukan sampah di sekitar Anda.</p>
  </div>

  <div style="display:grid; grid-template-columns: 1.35fr .9fr; gap:14px" class="lapor-grid">
    <div class="card mapbox">
      <div id="map"></div>
      <div style="height:10px"></div>
      <div class="alert info">
        <b>Lokasi terpilih:</b> <span id="pickedLocationText">Klik peta untuk memilih lokasi.</span>
      </div>
    </div>

    <div class="card" style="padding:16px">
      <form id="reportForm" method="POST" action="{{ route('warga.lapor.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="display:grid; gap:10px">
          <div>
            <label style="font-weight:800">Lokasi Sampah</label>
            <input class="input" type="text" name="location_address" value="{{ old('location_address') }}"
                   placeholder="Contoh: Jl. Merdeka No. 45, Bandung" required>
            <div class="mini" style="margin-top:6px">Bisa isi manual atau klik peta.</div>
          </div>

          <input type="hidden" id="lat" name="latitude" value="{{ old('latitude') }}">
          <input type="hidden" id="lng" name="longitude" value="{{ old('longitude') }}">

          <div>
            <label style="font-weight:800">Jenis Sampah</label>
            <select name="waste_type" required>
              <option value="">Pilih jenis sampah</option>
              @foreach (['organik','anorganik','plastik','kertas','kaca','logam','elektronik','campuran'] as $t)
                <option value="{{ $t }}" @selected(old('waste_type')===$t)>{{ ucfirst($t) }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label style="font-weight:800">Upload Foto (opsional)</label>
            <input class="input" style="padding:10px" type="file" name="photo" accept="image/*">
            <div class="mini" style="margin-top:6px">Foto membantu admin & petugas memverifikasi kondisi.</div>
          </div>

          <div>
            <label style="font-weight:800">Deskripsi (opsional)</label>
            <textarea rows="5" name="description" placeholder="Jelaskan kondisi sampah, perkiraan volume, dll.">{{ old('description') }}</textarea>
          </div>

          <button id="btnSubmit" class="btn btn-primary" type="submit" style="width:100%">Kirim Laporan</button>

          <div id="formAlert"></div>
          <ul id="formErrors" style="margin:0; padding-left:18px; color:#B91C1C"></ul>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    // Responsive columns
    (function(){
      const mq = window.matchMedia("(max-width: 980px)");
      function apply(){
        const grid = document.querySelector(".lapor-grid");
        if(!grid) return;
        grid.style.gridTemplateColumns = mq.matches ? "1fr" : "1.35fr .9fr";
      }
      mq.addEventListener("change", apply);
      apply();
    })();

    // Leaflet Map
    const map = L.map('map').setView([-6.9175, 107.6191], 13); // Bandung
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;
    function setPicked(lat, lng){
      document.getElementById('lat').value = lat.toFixed(7);
      document.getElementById('lng').value = lng.toFixed(7);
      document.getElementById('pickedLocationText').textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    }

    map.on('click', (e) => {
      const {lat, lng} = e.latlng;
      if(marker) marker.remove();
      marker = L.marker([lat,lng]).addTo(map);
      setPicked(lat,lng);
    });

    // Async submit (anti reload, tapi tetap pakai route store kamu)
    document.addEventListener('DOMContentLoaded', () => {
      const form = document.getElementById('reportForm');
      const alertBox = document.getElementById('formAlert');
      const errorList = document.getElementById('formErrors');
      const btn = document.getElementById('btnSubmit');

      form.addEventListener('submit', async (e) => {
        e.preventDefault();

        alertBox.innerHTML = '';
        errorList.innerHTML = '';
        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const fd = new FormData(form);

        try {
          const res = await fetch('{{ route('warga.lapor.store') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
            body: fd
          });

          const data = await res.json().catch(() => ({}));

          if (!res.ok) {
            if (res.status === 422 && data.errors) {
              Object.values(data.errors).flat().forEach(msg => {
                const li = document.createElement('li');
                li.textContent = msg;
                errorList.appendChild(li);
              });
              alertBox.innerHTML = `<div class="alert danger">${data.message || 'Validasi gagal'}</div>`;
            } else {
              alertBox.innerHTML = `<div class="alert danger">${data.message || 'Terjadi error'}</div>`;
            }
            return;
          }

          alertBox.innerHTML = `<div class="alert ok">${data.message || 'Laporan berhasil dikirim'}</div>`;
          form.reset();
          document.getElementById('pickedLocationText').textContent = 'Klik peta untuk memilih lokasi.';
          if(marker){ marker.remove(); marker=null; }
        } catch (err) {
          alertBox.innerHTML = `<div class="alert danger">Gagal koneksi. Coba lagi.</div>`;
        } finally {
          btn.disabled = false;
          btn.textContent = 'Kirim Laporan';
        }
      });
    });
  </script>
@endpush
