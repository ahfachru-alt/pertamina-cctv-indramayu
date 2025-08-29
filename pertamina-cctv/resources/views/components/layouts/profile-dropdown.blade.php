<div class="relative" x-data="{open:false}">
    <button @click="open=!open" class="flex items-center gap-2 px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
        <span class="text-sm">{{ auth()->user()->name ?? 'Guest' }}</span>
        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.24 4.5a.75.75 0 01-1.08 0l-4.24-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
    </button>
    <div x-show="open" @click.outside="open=false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded shadow-lg p-2">
        <a href="{{ route('profile') }}" class="block px-2 py-1 text-sm hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full text-left px-2 py-1 text-sm hover:bg-gray-100 dark:hover:bg-gray-800 rounded">Logout</button>
        </form>
    </div>
</div>

