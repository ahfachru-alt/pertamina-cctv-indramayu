<div class="min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat" style="background-image:url('/images/kilang.png')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 w-full max-w-md rounded-2xl bg-white/90 p-8 shadow-2xl backdrop-blur">
        <div class="mb-6 flex items-center gap-3">
            <img src="/images/Pertamina.png" alt="Pertamina" class="h-10 w-auto" />
            <div>
                <p class="text-xs uppercase tracking-widest text-gray-500">Kilang Pertamina Internasional</p>
                <h1 class="text-base font-semibold">RU VI Balongan</h1>
            </div>
        </div>
        <h2 class="mb-4 text-xl font-semibold">Verifikasi Email</h2>
        <p class="text-sm text-gray-700">Link verifikasi telah dikirim ke email Anda. Jika belum menerima, klik tombol di bawah untuk kirim ulang.</p>
        <form wire:submit.prevent="resend" class="mt-6">
            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow hover:bg-red-700">Kirim Ulang Email Verifikasi</button>
        </form>
        @if(session('status'))
            <p class="mt-4 text-sm text-emerald-600">{{ session('status') }}</p>
        @endif
    </div>
</div>

