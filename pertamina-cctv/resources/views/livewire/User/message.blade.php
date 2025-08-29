<x-app-layout>
    <div class="p-6 space-y-4">
        <h2 class="text-lg font-semibold">Pesan Realtime</h2>
        <form method="POST" action="{{ url('/messages') }}" class="flex items-center gap-2">
            @csrf
            <input name="to_id" type="number" placeholder="To User ID" class="rounded border-gray-300 dark:border-gray-700" required />
            <input name="message" type="text" placeholder="Tulis pesan..." class="flex-1 rounded border-gray-300 dark:border-gray-700" required />
            <button class="px-3 py-2 rounded bg-indigo-600 text-white">Kirim</button>
        </form>

        <div id="messages" class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded p-4 h-64 overflow-auto text-sm"></div>
    </div>

    <script>
        const me = {{ (int) auth()->id() }};
        window.Echo.private('messages.' + me)
          .listen('NewMessage', (e) => {
            const box = document.getElementById('messages');
            const row = document.createElement('div');
            row.textContent = `From ${e.fromId}: ${e.message}`;
            box.appendChild(row);
            box.scrollTop = box.scrollHeight;
          });
    </script>
</x-app-layout>

