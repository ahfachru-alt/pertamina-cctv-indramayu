<div class="h-[calc(100vh-6rem)] w-full">
    <div id="map" class="h-full w-full rounded-lg"></div>
    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const map = L.map('map').setView([-6.4, 108.35], 14);
            const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 20});
            const sat = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3']});
            osm.addTo(map);
            const baseLayers = { 'OSM': osm, 'Satelit': sat };
            L.control.layers(baseLayers, {}).addTo(map);
        </script>
    @endpush
</div>

