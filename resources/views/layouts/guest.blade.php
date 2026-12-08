<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RahmatKomputer') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#1D1D1F] antialiased bg-[#F5F5F7]">
        <div class="min-h-screen flex flex-col justify-between py-8 px-4">
            <div class="max-w-md w-full mx-auto">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[#515154] hover:text-[#1D1D1F] transition">
                    <span>&larr;</span>
                    <span>Kembali ke Halaman Utama</span>
                </a>
            </div>

            <div class="w-full max-w-md mx-auto my-8">
                <div class="flex flex-col items-center text-center mb-6">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <x-application-logo class="w-10 h-10" />
                        <span class="font-display text-xl font-semibold tracking-tight text-[#1D1D1F]">RahmatKomputer</span>
                    </a>
                </div>

                <div class="bg-white border border-[#D2D2D7] rounded-3xl px-6 py-7 sm:px-8">
                    {{ $slot }}
                </div>
            </div>

            <div class="text-center text-xs text-[#6E6E73]">
                Sistem Informasi Inventori &amp; Kasir Perangkat Keras
            </div>
        </div>
    </body>
</html>
