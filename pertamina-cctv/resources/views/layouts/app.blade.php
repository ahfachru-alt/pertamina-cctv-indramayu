<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            <div class="flex">
                <x-layouts.sidebar class="hidden md:block">
                    <x-slot:name="theme">
                        <x-theme-toggle />
                    </x-slot:name>
                    <a href="{{ url('/dashboard') }}" target="_blank" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-white/10">Dashboard</a>
                    <a href="{{ route('admin.dashboard') }}" target="_blank" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-white/10">Admin</a>
                    <a href="{{ route('user.dashboard') }}" target="_blank" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-white/10">User</a>
                </x-layouts.sidebar>
                <div class="flex-1 md:ml-72">
                    <livewire:layout.navigation />

                    @if (isset($header))
                        <header class="bg-white dark:bg-gray-800 shadow">
                            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endif

                    <main>
                        {{ $slot }}
                    </main>
                </div>
            </div>
        </div>
    </body>
</html>
