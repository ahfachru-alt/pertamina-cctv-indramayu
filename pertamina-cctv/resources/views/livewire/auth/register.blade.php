@php($title = 'Daftar - Kilang Pertamina Internasional')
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

        <h2 class="mb-4 text-xl font-semibold">Buat Akun</h2>

        <form wire:submit.prevent="register" class="space-y-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Nama</label>
                <input type="text" wire:model.defer="name" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
                @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Email</label>
                <div class="mt-1 flex items-center rounded-lg border border-gray-300 bg-white shadow-sm focus-within:border-red-500 focus-within:ring-1 focus-within:ring-red-500">
                    <span class="pl-3 pr-2 text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="h-5 w-5"><path fill="#f44336" d="M41,37c0,2.2-1.8,4-4,4H11c-2.2,0-4-1.8-4-4V11c0-2.2,1.8-4,4-4h26c2.2,0,4,1.8,4,4V37z"/><path fill="#fff" d="M24,27.4L7,16.1V14l17,11l17-11v2.1L24,27.4z"/></svg>
                    </span>
                    <input type="email" wire:model.defer="email" class="w-full rounded-r-lg border-0 bg-transparent py-2 pr-3 text-gray-900 focus:ring-0" required />
                </div>
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Password</label>
                <input type="password" wire:model.defer="password" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input type="password" wire:model.defer="password_confirmation" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
            </div>
            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow hover:bg-red-700">Daftar</button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-red-600 hover:underline" target="_blank">Login</a>
        </p>
    </div>
</div>