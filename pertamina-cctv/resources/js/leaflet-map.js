import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const map = L.map('map').setView([-6.328, 108.325], 14);

const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '&copy; OpenStreetMap'
}).addTo(map);

const satellite = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
  subdomains: ['mt0','mt1','mt2','mt3'],
  maxZoom: 20,
  attribution: 'Satellite'
});

L.control.layers({ 'OpenStreetMap': osm, 'Satellite': satellite }).addTo(map);

// Dummy fetch: in real app, replace with Livewire endpoint returning buildings->rooms->cctvs
async function loadData() {
  const res = await fetch('/api/cctvs');
  if (!res.ok) return [];
  return await res.json();
}

const layers = {
  online: L.layerGroup().addTo(map),
  offline: L.layerGroup().addTo(map),
  maintenance: L.layerGroup().addTo(map),
};

function statusColor(status) {
  return status === 'online' ? 'green' : status === 'offline' ? 'red' : 'yellow';
}

function addMarker(cctv) {
  const color = statusColor(cctv.status);
  const marker = L.circleMarker([cctv.lat, cctv.lng], {
    radius: 8,
    color,
    fillColor: color,
    fillOpacity: 0.9
  }).bindPopup(`
    <div class="text-sm">
      <div class="font-semibold">${cctv.building} - ${cctv.room}</div>
      <div>IP: ${cctv.ip_address}</div>
      <a class="text-indigo-600 underline" href="/cctv/${cctv.id}">Live</a>
    </div>
  `);
  layers[cctv.status].addLayer(marker);
}

(async () => {
  try {
    const data = await loadData();
    data.forEach(addMarker);
  } catch {}
})();

// Filters
const filterButtons = document.querySelectorAll('[data-filter]');
filterButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    const type = btn.getAttribute('data-filter');
    const visible = map.hasLayer(layers[type]);
    if (visible) {
      map.removeLayer(layers[type]);
    } else {
      map.addLayer(layers[type]);
    }
  });
});