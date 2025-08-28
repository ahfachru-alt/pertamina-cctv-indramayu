<div x-data="themeToggle()" class="flex items-center gap-2">
    <button @click="set('light')" class="rounded p-1 text-white/80 hover:bg-white/10" title="Light">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5"><path fill="currentColor" d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12m0 4a1 1 0 0 1-1-1v-1a1 1 0 1 1 2 0v1a1 1 0 0 1-1 1m0-18a1 1 0 0 1-1-1V2a1 1 0 1 1 2 0v1a1 1 0 0 1-1 1M4 13H3a1 1 0 1 1 0-2h1a1 1 0 1 1 0 2m17 0h-1a1 1 0 1 1 0-2h1a1 1 0 1 1 0 2M6.22 20.31a1 1 0 0 1-.71-1.71l.7-.7a1 1 0 1 1 1.42 1.41l-.7.7a1 1 0 0 1-.71.3m11.6 0a1 1 0 0 1-.71-.3l-.7-.7a1 1 0 1 1 1.41-1.41l.7.7a1 1 0 0 1-.7 1.71M6.22 5.64a1 1 0 0 1-.71-1.7l.7-.71a1 1 0 0 1 1.42 1.42l-.7.7a1 1 0 0 1-.71.29m11.6 0a1 1 0 0 1-.71-.29l-.7-.7a1 1 0 1 1 1.41-1.42l.7.71a1 1 0 0 1-.7 1.7"/></svg>
    </button>
    <button @click="set('dark')" class="rounded p-1 text-white/80 hover:bg-white/10" title="Dark">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5"><path fill="currentColor" d="M11.75 22a10.24 10.24 0 0 1-3.67-.69 10.31 10.31 0 0 1-6.01-12.69 1 1 0 0 1 1.64-.43 8.25 8.25 0 0 0 11.45 0 1 1 0 0 1 1.64.43A10.31 10.31 0 0 1 11.75 22m-8.2-11.97a8.31 8.31 0 0 0 12.16 6.85A10.3 10.3 0 0 1 5.5 4.05a8.28 8.28 0 0 0-1.95 5.98Z"/></svg>
    </button>
    <button @click="set('system')" class="rounded p-1 text-white/80 hover:bg-white/10" title="System">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5"><path fill="currentColor" d="M11 2v2H3v16h18V4h-8V2h10v20H1V2z"/><path fill="currentColor" d="M7 8h10v8H7z"/></svg>
    </button>
    <script>
        function themeToggle() {
            const apply = (mode) => {
                const root = document.documentElement;
                if (mode === 'dark') root.classList.add('dark'); else root.classList.remove('dark');
            };
            const init = () => {
                const saved = localStorage.getItem('theme-mode') || 'system';
                if (saved === 'system') apply(window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                else apply(saved);
            };
            init();
            return {
                set(mode) {
                    if (mode === 'system') localStorage.removeItem('theme-mode'); else localStorage.setItem('theme-mode', mode);
                    const effective = mode === 'system' ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light') : mode;
                    apply(effective);
                }
            }
        }
    </script>
</div>

