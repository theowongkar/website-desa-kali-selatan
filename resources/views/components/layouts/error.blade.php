<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Metadata --}}
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Desa Kali Selatan">

    {{-- Logo dan Judul Halaman --}}
    <link rel="shortcut icon" href="{{ asset('assets/images/minahasa-logo.png') }}" type="image/x-icon">
    <title>{{ config('app.name') }}</title>

    {{-- Styles / Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50 font-sans antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-12">
        {{-- Background Decoration --}}
        <div class="pointer-events-none absolute -left-32 -top-32 size-96 rounded-full bg-primary/4 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-32 size-96 rounded-full bg-primary/4 blur-3xl"></div>

        {{-- Main Content --}}
        <div class="relative w-full max-w-lg">
            {{ $slot }}
        </div>
    </main>

</body>

</html>
