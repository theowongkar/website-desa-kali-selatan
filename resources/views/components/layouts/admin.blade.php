<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Metadata --}}
    <meta name="description"
        content="Website informasi dan pelayanan digital desa yang menyediakan informasi mengenai profil desa, berita dan pengumuman, serta data kependudukan.">
    <meta name="author" content="Desa Kali Selatan">

    {{-- Logo dan Judul Halaman --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/minahasa-logo.png') }}" type="image/x-icon">
    <title>{{ isset($title) ? $title . ' | ' . config('app.name') : config('app.name') }}</title>

    {{-- Styles / Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @stack('styles')
</head>

<body class="font-sans antialiased">

    <div x-data="{ sidebarOpen: false, userMenuOpen: false }" @keydown.escape.window="sidebarOpen = false; userMenuOpen = false"
        class="min-h-screen">
        {{-- Sidebar --}}
        <x-layouts.admin-sidebar />

        {{-- Layout Utama --}}
        <div class="flex min-h-screen flex-col lg:pl-64">
            {{-- Header --}}
            <x-layouts.admin-header title="{{ $title }}" />

            {{-- Konten --}}
            <main id="main-content" class="relative flex-1 bg-gray-100/60">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            <x-layouts.admin-footer />
        </div>
    </div>

    {{-- Script --}}
    @stack('scripts')
</body>

</html>
