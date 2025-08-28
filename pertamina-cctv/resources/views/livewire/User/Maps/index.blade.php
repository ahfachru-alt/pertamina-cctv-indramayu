<div class="relative h-[calc(100vh-6rem)] w-full">
    <div class="absolute right-4 top-4 z-10 flex gap-2 rounded-lg bg-white/90 p-2 shadow">
        <button id="filter-all" class="rounded bg-gray-800 px-3 py-1 text-white">All</button>
        <button id="filter-online" class="rounded bg-green-600 px-3 py-1 text-white">Online</button>
        <button id="filter-offline" class="rounded bg-red-600 px-3 py-1 text-white">Offline</button>
        <button id="filter-maint" class="rounded bg-yellow-500 px-3 py-1 text-white">Maint</button>
    </div>
    <div id="map" class="h-full w-full rounded-lg"></div>
    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const map = L.map('map').setView([-6.4, 108.35], 14);
            const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 20});
            const sat = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3']});
            osm.addTo(map);
            L.control.layers({ 'OSM': osm, 'Satelit': sat }, {}).addTo(map);

            const buildingMarkers = L.layerGroup().addTo(map);
            const cctvMarkers = L.layerGroup().addTo(map);
            let currentFilter = 'all';

            function cctvColor(status){
                if(status === 'online') return 'green';
                if(status === 'maintenance') return 'yellow';
                return 'red';
            }

            function renderBuildings(){
                fetch('{{ url('/api/map/buildings') }}')
                    .then(r => r.json())
                    .then(items => {
                        buildingMarkers.clearLayers();
                        items.forEach(b => {
                            if(!b.lat || !b.lng) return;
                            const m = L.marker([b.lat, b.lng]).addTo(buildingMarkers);
                            m.bindPopup(`<b>${b.name}</b><br/><button data-bid="${b.id}" class="btn-zoom">Tampilkan CCTV</button>`);
                            m.on('click', () => loadCctvs(b));
                        });
                    });
            }

            function loadCctvs(building){
                map.setView([building.lat, building.lng], 17);
                fetch(`{{ url('/api/map/buildings') }}/${building.id}/cctvs`)
                    .then(r => r.json())
                    .then(items => {
                        cctvMarkers.clearLayers();
                        items.filter(i => currentFilter==='all' || i.status===currentFilter)
                             .forEach(c => {
                                if(!c.lat || !c.lng) return;
                                const icon = L.divIcon({className:'', html:`<span style="display:inline-block;width:12px;height:12px;border-radius:9999px;background:${cctvColor(c.status)}"></span>`});
                                const m = L.marker([c.lat, c.lng], {icon}).addTo(cctvMarkers);
                                m.bindPopup(`<b>${c.name}</b><br>Status: ${c.status}<br/><a href="{{ url('/stream/live') }}/${c.id}" target="_blank" class="text-blue-600 underline">LIVE</a>`);
                             });
                    });
            }

            document.getElementById('filter-all').onclick = () => { currentFilter='all'; cctvMarkers.clearLayers(); };
            document.getElementById('filter-online').onclick = () => { currentFilter='online'; cctvMarkers.clearLayers(); };
            document.getElementById('filter-offline').onclick = () => { currentFilter='offline'; cctvMarkers.clearLayers(); };
            document.getElementById('filter-maint').onclick = () => { currentFilter='maintenance'; cctvMarkers.clearLayers(); };

            renderBuildings();
        </script>
    @endpush
</div>

