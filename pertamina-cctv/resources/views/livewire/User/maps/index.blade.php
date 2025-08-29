<x-app-layout>
    <div class="p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold">Maps</h2>
            <div class="flex items-center gap-2">
                <input id="search" type="text" placeholder="Cari gedung..." class="rounded border-gray-300 dark:border-gray-700" />
                <div class="flex items-center gap-2">
                    <button data-filter="online" class="h-4 w-4 rounded-full bg-green-500" title="CCTV Online"></button>
                    <button data-filter="offline" class="h-4 w-4 rounded-full bg-red-500" title="CCTV Offline"></button>
                    <button data-filter="maintenance" class="h-4 w-4 rounded-full bg-yellow-400" title="CCTV Maintenance"></button>
                </div>
            </div>
        </div>
        <div id="map" class="w-full h-[70vh] rounded shadow-3d"></div>
    </div>

    @vite(['resources/js/leaflet-map.js'])
</x-app-layout>

