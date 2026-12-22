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
    <body class="font-sans text-gray-900 antialiased bg-surface">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-surface">
            <div class="flex flex-col items-center text-center mb-6">
                <div class="flex items-center justify-center mb-3">
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-primary shadow-md">
                        <svg class="w-8 h-8 fill-current text-white" viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg">
                            <path d="M208,24H72A32,32,0,0,0,40,56V224a8,8,0,0,0,8,8H192a8,8,0,0,0,0-16H56a16,16,0,0,1,16-16H208a8,8,0,0,0,8-8V32A8,8,0,0,0,208,24Zm-8,160H72a31.82,31.82,0,0,0-16,4.29V56A16,16,0,0,1,72,40H200Z"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="text-2xl font-bold text-primary tracking-tight">SIMPUS</h1>
                <p class="text-sm text-gray-600 mt-1">Sistem Informasi Manajemen Perpustakaan</p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white shadow-lg border border-stone-200 overflow-hidden sm:rounded-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
