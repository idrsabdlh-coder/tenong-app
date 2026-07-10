<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Tenong.id') }} — {{ $title ?? 'Dashboard' }}</title>
        <meta name="description" content="Sistem Pencatatan & Pelaporan Kemitraan Titip Jual untuk UMKM">

        {{-- Scripts --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Livewire --}}
        @livewireStyles
    </head>

    {{--
        DESIGN.md:
        Background: Level 0 = #FAFAF9 (background-warm)
        Font: Hanken Grotesk (loaded via app.css @import)
    --}}
    <body class="font-sans antialiased bg-background-warm text-on-surface min-h-screen">

        {{-- Top Navigation --}}
        @include('layouts.navigation')

        {{-- Page Heading Slot --}}
        @isset($header)
            <div class="bg-surface-card border-b border-outline-v/20 shadow-card">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    {{ $header }}
                </div>
            </div>
        @endisset

        {{-- Main Content --}}
        <main id="main-content" class="min-h-[calc(100vh-4rem)]">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="mt-auto border-t border-outline-v/20 bg-surface-card">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <p class="text-label-sm text-on-surface-v text-center">
                    &copy; {{ date('Y') }}
                    <span class="font-semibold text-primary">Tenong.id</span>
                    — Sistem Kemitraan Titip Jual
                </p>
            </div>
        </footer>

        @livewireScripts
        @stack('scripts')
    </body>
</html>
