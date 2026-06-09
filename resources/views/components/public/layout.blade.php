<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ ($pageTitle ?? 'Portal') . ' | ' . config('app.name', 'Sistema Escolar') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-['Outfit'] text-slate-900">
        <div class="min-h-screen bg-[#f8fafc]">
            <div class="bg-[#213750] text-slate-100">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-3 text-xs sm:flex-row sm:items-center sm:justify-between lg:px-10">
                    <p class="tracking-[0.18em] text-cyan-100">INFO: Plataforma institucional de gestão e comunicação escolar</p>
                    <div class="flex flex-wrap items-center gap-4 text-slate-200">
                        <span>+244 222 000 000</span>
                        <span>secretaria@escola.ao</span>
                        <span>Seg - Sex: 08:00 - 16:30</span>
                    </div>
                </div>
            </div>

            <header class="bg-[#243b55]">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-10">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-lg bg-[#f4b400] text-base font-bold text-slate-950">SE</span>
                        <span class="text-2xl font-extrabold tracking-tight text-[#f4b400]">Sistema Escolar</span>
                    </a>

                    <nav class="hidden items-center gap-7 text-sm font-medium uppercase tracking-[0.15em] text-slate-200 lg:flex">
                        <a href="{{ route('home') }}" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Início</a>
                        <a href="{{ route('public.courses') }}" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Cursos</a>
                        <a href="{{ route('public.announcements') }}" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Comunicados</a>
                        <a href="{{ route('public.news') }}" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Notícias</a>
                        <a href="{{ route('home') }}#contactos" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Contactos</a>
                    </nav>

                    <a href="{{ route('login') }}" class="rounded-sm bg-[#f4b400] px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-slate-950 transition hover:bg-[#ffd25c]">
                        Entrar no sistema
                    </a>
                </div>
            </header>

            <main>
                {{ $slot }}
            </main>

            <footer class="mt-10 border-t border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-6 text-sm text-slate-600 lg:flex-row lg:items-center lg:justify-between lg:px-10">
                    <div>
                        <p class="font-semibold text-slate-900">Sistema Escolar</p>
                        <p class="mt-1">Portal institucional de informação e acesso ao sistema interno de gestão escolar.</p>
                    </div>
                    <div class="flex flex-col gap-2 text-left lg:text-right">
                        <a href="https://github.com/DeodatoSebasti1/sistemaescolar" target="_blank" rel="noreferrer" class="font-medium text-cyan-700 transition hover:text-cyan-900">GitHub do projeto</a>
                        <p>&copy; {{ $currentYear }} Sistema Escolar. Informação oficial da instituição.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
