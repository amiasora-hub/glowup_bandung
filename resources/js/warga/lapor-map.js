import L from "leaflet";
import "leaflet/dist/leaflet.css";

// Fix icon path di Vite (biar marker ga hilang)
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
  iconRetinaUrl: new URL("leaflet/dist/images/marker-icon-2x.png", import.meta.url).toString(),
  iconUrl: new URL("leaflet/dist/images/marker-icon.png", import.meta.url).toString(),
  shadowUrl: new URL("leaflet/dist/images/marker-shadow.png", import.meta.url).toString(),
});

document.addEventListener("DOMContentLoaded", () => {
  const mapEl = document.getElementById("mapWarga");
  if (!mapEl) return;

  const latInput = document.getElementById("latitude");
  const lngInput = document.getElementById("longitude");
  const lokasiText = document.getElementById("lokasiTerpilih");

  // Default center: Bandung
  const defaultLat = -6.9175;
  const defaultLng = 107.6191;

  const map = L.map("mapWarga").setView([defaultLat, defaultLng], 13);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: "&copy; OpenStreetMap",
  }).addTo(map);

  let marker = null;

  async function reverseGeocode(lat, lng) {
    try {
      const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`;
      const res = await fetch(url, {
        headers: {
          "Accept": "application/json",
        },
      });
      const data = await res.json();
      return data?.display_name || `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    } catch (e) {
      return `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    }
  }

  async function setLocation(lat, lng) {
    latInput.value = lat;
    lngInput.value = lng;

    if (!marker) marker = L.marker([lat, lng]).addTo(map);
    marker.setLatLng([lat, lng]);

    map.setView([lat, lng], 16);

    const label = await reverseGeocode(lat, lng);
    if (lokasiText) lokasiText.textContent = label;
  }

  // Klik map -> set marker + simpan lat lng
  map.on("click", async (e) => {
    const { lat, lng } = e.latlng;
    await setLocation(lat, lng);
  });

  // Optional: coba ambil lokasi user (kalau di-allow browser)
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      async (pos) => {
        await setLocation(pos.coords.latitude, pos.coords.longitude);
      },
      () => {
        // kalau user deny, biarin default Bandung
      },
      { enableHighAccuracy: true, timeout: 5000 }
    );
  }
});