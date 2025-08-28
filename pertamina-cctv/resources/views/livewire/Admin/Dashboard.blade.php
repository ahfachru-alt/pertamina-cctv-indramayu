<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Admin Dashboard</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">User Aktif</p>
                <p class="mt-2 text-2xl font-semibold">{{ $activeUsers }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">User Offline</p>
                <p class="mt-2 text-2xl font-semibold">{{ $offlineUsers }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Gedung</p>
                <p class="mt-2 text-2xl font-semibold">{{ $buildings }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">CCTV (Total)</p>
                <p class="mt-2 text-2xl font-semibold">{{ $cctvs }}</p>
                <div class="mt-2 flex gap-3 text-xs text-gray-600 dark:text-gray-300">
                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-green-500"></span> {{ $cctvOnline }}</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-red-500"></span> {{ $cctvOffline }}</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-yellow-400"></span> {{ $cctvMaintenance }}</span>
                </div>
            </div>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('admin.exports.users') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-white shadow hover:bg-emerald-700">Unduh Users</a>
            <a href="{{ route('admin.exports.buildings') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-white shadow hover:bg-emerald-700">Unduh Buildings</a>
            <a href="{{ route('admin.exports.rooms') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-white shadow hover:bg-emerald-700">Unduh Rooms</a>
            <a href="{{ route('admin.exports.cctvs') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-white shadow hover:bg-emerald-700">Unduh CCTVs</a>
        </div>
    </div>
</x-app-layout>

