@php($title = 'Reset Password - Kilang Pertamina Internasional')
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

        <h2 class="mb-4 text-xl font-semibold">Masukkan OTP & Password Baru</h2>

        <form wire:submit.prevent="resetPassword" class="space-y-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Email</label>
                <input type="email" wire:model.defer="email" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Kode OTP</label>
                <input type="text" wire:model.defer="otp" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" maxlength="6" required />
                @error('otp')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Password Baru</label>
                <input type="password" wire:model.defer="password" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input type="password" wire:model.defer="password_confirmation" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
            </div>
            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow hover:bg-red-700">Reset Password</button>
        </form>

        @if(session('status'))
            <p class="mt-4 text-sm text-emerald-600">{{ session('status') }}</p>
        @endif
    </div>
</div>

