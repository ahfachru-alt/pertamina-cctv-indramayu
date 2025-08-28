<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Kilang Pertamina Internasional - CCTV Monitoring</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans">
        <div class="relative min-h-screen bg-cover bg-center bg-no-repeat" style="background-image:url('/images/kilang.png')">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-[2px]"></div>

            <header class="relative z-10 flex items-center justify-between px-6 py-4">
                <div class="flex items-center gap-3">
                    <img src="/images/Pertamina.png" alt="Pertamina" class="h-10 w-auto drop-shadow-md"/>
                    <div class="text-white">
                        <p class="text-xs uppercase tracking-widest opacity-80">Kilang Pertamina Internasional</p>
                        <h1 class="text-lg font-semibold">RU VI Balongan - CCTV Monitoring</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" target="_blank" class="rounded-md bg-white/90 px-4 py-2 text-sm font-semibold text-gray-900 shadow hover:bg-white">Login</a>
                    <a href="{{ route('register') }}" target="_blank" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700">Register</a>
                </div>
            </header>

            <main class="relative z-10 flex min-h-[70vh] items-center justify-center px-6">
                <div class="max-w-4xl rounded-2xl border border-white/10 bg-white/5 p-8 text-center text-white shadow-2xl backdrop-blur-md">
                    <h2 class="text-3xl font-bold md:text-4xl">Sistem Monitoring CCTV Kilang Pertamina Internasional</h2>
                    <p class="mt-3 text-white/80">Realtime streaming RTSP → HLS, peta OSM & Satelit, marker gedung & CCTV, dashboard admin/user, notifikasi, dan tema industrial 3D modern.</p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ url('/dashboard') }}" target="_blank" class="rounded-lg bg-white/90 px-5 py-3 text-sm font-semibold text-gray-900 shadow hover:bg-white">Masuk ke Dashboard</a>
                        <a href="{{ route('login') }}" target="_blank" class="rounded-lg border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20">Mulai Sekarang</a>
                    </div>
                </div>
            </main>

            <footer class="relative z-10 px-6 py-6 text-center text-xs text-white/70">
                © {{ date('Y') }} Kilang Pertamina Internasional • RU VI Balongan
            </footer>
        </div>
    </body>
</html>

