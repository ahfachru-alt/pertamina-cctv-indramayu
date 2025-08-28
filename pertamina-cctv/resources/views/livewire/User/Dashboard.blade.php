<x-app-layout>
    <div class="p-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">User Dashboard</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Gedung</p>
                <p class="mt-2 text-2xl font-semibold">{{ $buildings }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Ruangan</p>
                <p class="mt-2 text-2xl font-semibold">{{ $rooms }}</p>
            </div>
            <div class="rounded-xl bg-white p-4 shadow dark:bg-gray-800">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total CCTV</p>
                <p class="mt-2 text-2xl font-semibold">{{ $cctvs }}</p>
            </div>
        </div>
    </div>
</x-app-layout>

