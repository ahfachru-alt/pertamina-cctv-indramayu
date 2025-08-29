<aside class="w-72 bg-white/70 dark:bg-gray-900/70 backdrop-blur border-r border-gray-200 dark:border-gray-800 min-h-screen p-4">
    <div class="flex items-center gap-3 mb-6">
        <img src="/images/pertamina.png" alt="Pertamina" class="h-10" />
        <div>
            <div class="text-xs uppercase text-gray-500">Platform</div>
            <div class="font-semibold">Monitoring CCTV</div>
        </div>
    </div>
    <nav class="space-y-4 text-sm">
        <div>
            <div class="text-xs text-gray-400">Dashboard</div>
            <a href="{{ route('admin.dashboard') }}" class="block mt-1 px-3 py-2 rounded bg-indigo-600 text-white">Signal Analistyc & Excel</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Table</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Table User</a>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Create</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">User</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">User List</a>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Create User</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Maps</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Maps List</a>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Create Maps</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Location</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Location List</a>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Create Location</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Contact</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Contact List</a>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Create Contact</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Notification</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Notification</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Message</div>
            <a class="block px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Message</a>
        </div>
        <div>
            <div class="text-xs text-gray-400">Theme</div>
            <div class="flex gap-2 px-3 py-2">
                <button x-data @click="document.documentElement.classList.remove('dark'); localStorage.theme='light'" class="h-6 w-6 rounded-full bg-yellow-300"></button>
                <button x-data @click="document.documentElement.classList.add('dark'); localStorage.theme='dark'" class="h-6 w-6 rounded-full bg-gray-800"></button>
                <button x-data @click="localStorage.removeItem('theme')" class="h-6 w-6 rounded-full bg-slate-400"></button>
            </div>
        </div>
    </nav>
</aside>

