<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistema Escolar') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Outfit'] antialiased text-slate-900">
        <div class="min-h-screen">
            @include('layouts.navigation')
            <main class="lg:pl-72">
                @isset($header)
                    <header class="border-b border-slate-200/70 bg-white/70 backdrop-blur">
                        <div class="px-6 py-5 lg:px-10">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <div class="px-4 py-6 sm:px-6 lg:px-10 lg:py-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
