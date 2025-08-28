<aside {{ $attributes->merge(['class' => 'group fixed inset-y-0 left-0 z-40 w-72 bg-zinc-900 text-white shadow-2xl']) }}>
    <div class="flex h-16 items-center gap-3 px-5">
        <img src="/images/Pertamina.png" alt="Pertamina" class="h-8 w-auto" />
        <div>
            <p class="text-[10px] uppercase tracking-wider text-white/60">Kilang Pertamina Internasional</p>
            <p class="text-sm font-semibold">RU VI Balongan</p>
        </div>
        <div class="ml-auto">
            {{ $theme ?? '' }}
        </div>
    </div>
    <nav class="mt-2 space-y-1 px-4 text-sm">
        {{ $slot }}
    </nav>
</aside>

