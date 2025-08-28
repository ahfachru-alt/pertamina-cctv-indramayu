@php($title = 'Masuk - Kilang Pertamina Internasional')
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

        <h2 class="mb-4 text-xl font-semibold">Masuk Akun</h2>

        <form wire:submit.prevent="login" class="space-y-4">
            <div>
                <label class="text-sm font-medium text-gray-700">Email</label>
                <input type="email" wire:model.defer="email" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required autofocus />
                @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">Password</label>
                <input type="password" wire:model.defer="password" class="mt-1 w-full rounded-lg border-gray-300 bg-white text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500" required />
                @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" wire:model="remember" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                    Remember me
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-red-600 hover:underline" target="_blank">Forgot password?</a>
            </div>
            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 font-semibold text-white shadow hover:bg-red-700">Login</button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-red-600 hover:underline" target="_blank">Register</a>
        </p>
    </div>
</div>