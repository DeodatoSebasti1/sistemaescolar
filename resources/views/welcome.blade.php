<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Sistema Escolar') }}</title>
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

            <section id="inicio" class="relative overflow-hidden bg-[#243b55]">
                <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(17,28,43,0.92)_0%,rgba(29,46,69,0.86)_48%,rgba(36,59,85,0.66)_100%)]"></div>
                <div class="absolute inset-0 bg-cover bg-center opacity-25" style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80');"></div>

                <header class="relative z-20">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-10">
                        <a href="#inicio" class="flex items-center gap-3">
                            <span class="grid h-11 w-11 place-items-center rounded-lg bg-[#f4b400] text-base font-bold text-slate-950">SE</span>
                            <span class="text-2xl font-extrabold tracking-tight text-[#f4b400]">Sistema Escolar</span>
                        </a>

                        <nav class="hidden items-center gap-7 text-sm font-medium uppercase tracking-[0.15em] text-slate-200 lg:flex">
                            <a href="#inicio" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Início</a>
                            <a href="{{ route('public.courses') }}" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Cursos</a>
                            <a href="{{ route('public.news') }}" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Notícias</a>
                            <a href="#contactos" class="relative transition hover:text-white after:absolute after:-bottom-2 after:left-0 after:h-0.5 after:w-0 after:bg-[#f4b400] after:transition-all hover:after:w-full">Contactos</a>
                        </nav>

                        <a href="{{ route('login') }}" class="rounded-sm bg-[#f4b400] px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-slate-950 transition hover:bg-[#ffd25c]">
                            Entrar no sistema
                        </a>
                    </div>
                </header>

                <div class="relative z-10 mx-auto grid max-w-7xl gap-10 px-6 pb-14 pt-6 lg:grid-cols-[0.95fr_1.05fr] lg:px-10 lg:pb-20 lg:pt-10">
                    <div class="max-w-2xl self-center">
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-[#f4b400]">Portal escolar para toda a comunidade</p>
                        <h1 class="mt-5 text-[1.9rem] font-extrabold uppercase leading-[1] tracking-tight text-white sm:text-[2.35rem] lg:text-[3.2rem]">
                            Informação, acesso e acompanhamento institucional
                        </h1>
                        <p class="mt-6 max-w-xl border-l-4 border-[#f4b400] pl-4 text-base leading-8 text-slate-200 sm:text-lg">
                            A página pública da escola apresenta comunicados, notícias, calendário do ano letivo e contactos oficiais. O sistema interno continua reservado a utilizadores autorizados pela secretaria e administração.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="{{ route('public.courses') }}" class="rounded-sm bg-white px-6 py-4 text-sm font-bold uppercase tracking-[0.14em] text-slate-950 transition hover:bg-slate-100">
                                Ver cursos
                            </a>
                            <a href="#contactos" class="rounded-sm border border-white/30 px-6 py-4 text-sm font-bold uppercase tracking-[0.14em] text-white transition hover:bg-white/10">
                                Contactos
                            </a>
                        </div>
                    </div>

                    <div x-data="{ active: 0, total: {{ $slides->count() }} }" class="relative min-h-[440px] self-end lg:min-h-[560px]">
                        <div class="absolute inset-x-8 bottom-0 top-12 rounded-[2rem] bg-white/8 backdrop-blur-sm"></div>

                        @foreach ($slides as $index => $slide)
                            <div x-show="active === {{ $index }}" x-transition.opacity.duration.500ms class="absolute inset-0">
                                <div class="absolute right-0 top-0 hidden h-full w-[78%] overflow-hidden rounded-tl-[2rem] rounded-bl-[2rem] border border-white/10 bg-gradient-to-b from-white/10 to-white/5 lg:block">
                                    <img
                                        src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=900&q=80"
                                        alt="Comunidade escolar"
                                        class="h-full w-full object-cover object-center opacity-90"
                                    >
                                </div>

                                <div class="absolute left-0 top-8 z-10 max-w-sm rounded-[1.5rem] border border-white/10 bg-[#2b415c]/85 p-6 shadow-2xl shadow-slate-950/30 backdrop-blur">
                                    <span class="inline-flex rounded-full bg-[#f4b400]/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#f4b400]">{{ $slide['tag'] }}</span>
                                    <h2 class="mt-4 text-lg font-bold uppercase leading-tight text-white sm:text-[1.35rem]">{{ $slide['title'] }}</h2>
                                    <p class="mt-4 text-sm leading-7 text-slate-200">{{ $slide['description'] }}</p>
                                    <a href="{{ $slide['anchor'] }}" class="mt-6 inline-flex rounded-sm bg-white px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-slate-950 transition hover:bg-slate-100">
                                        {{ $slide['button'] }}
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        <div class="absolute bottom-5 left-0 z-20 flex gap-3">
                            @foreach ($slides as $index => $slide)
                                <button @click="active = {{ $index }}" class="h-3 w-10 rounded-full transition"
                                    :class="active === {{ $index }} ? 'bg-[#f4b400]' : 'bg-white/30 hover:bg-white/50'"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section id="cursos" class="relative z-20 mx-auto -mt-2 max-w-7xl px-6 lg:px-10">
                <div class="grid gap-5 bg-white px-0 py-10 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($highlights as $index => $highlight)
                        <article class="px-4 text-center">
                            <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-slate-50">
                                @if ($index === 0)
                                    <svg class="h-8 w-8 text-[#f4b400]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 10.5 12 4l9 6.5" />
                                        <path d="M5 9.5V20h14V9.5" />
                                        <path d="M9 20v-5h6v5" />
                                    </svg>
                                @elseif ($index === 1)
                                    <svg class="h-8 w-8 text-[#f4b400]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M7 3h8l4 4v14H7z" />
                                        <path d="M15 3v4h4" />
                                        <path d="M10 12h6M10 16h6M10 8h2" />
                                    </svg>
                                @elseif ($index === 2)
                                    <svg class="h-8 w-8 text-[#f4b400]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="2.5" />
                                        <path d="M19.4 15A8 8 0 0 0 13 4.6" />
                                        <path d="M10.7 4.3A8 8 0 0 0 4.5 14" />
                                        <path d="M5 18.6A8 8 0 0 0 18.8 9.8" />
                                    </svg>
                                @else
                                    <svg class="h-8 w-8 text-[#f4b400]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M4 6h16v12H4z" />
                                        <path d="M8 10h8M8 14h5" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $highlight['title'] }}</h3>
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $highlight['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <main class="pb-12">
                <section id="comunicados" class="section-fade mx-auto max-w-7xl px-6 py-12 lg:px-10">
                    <div class="mb-8 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">Comunicados</p>
                            <h2 class="mt-2 text-lg font-bold tracking-tight text-slate-950 sm:text-[1.65rem]">Comunicados oficiais da escola</h2>
                        </div>
                        <p class="max-w-2xl text-sm leading-7 text-slate-600">Avisos institucionais, orientações da secretaria, actualizações administrativas e informações relevantes para alunos, encarregados e professores.</p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($announcements as $announcement)
                            <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-[#f4b400]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-[#b88400]">{{ $announcement['category'] }}</span>
                                    <span class="text-sm text-slate-500">{{ $announcement['date'] }}</span>
                                </div>
                                <h3 class="mt-4 text-xl font-semibold text-slate-950">{{ $announcement['title'] }}</h3>
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $announcement['summary'] }}</p>
                                <a href="{{ route('public.announcements') }}" class="mt-5 inline-flex text-sm font-semibold text-cyan-700 transition hover:text-cyan-900">Ler mais</a>
                            </article>
                        @endforeach
                    </div>

                    @if ($hasMoreAnnouncements)
                        <div class="mt-8 flex justify-center">
                            <a href="{{ route('public.announcements') }}" class="rounded-sm border border-slate-300 px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-slate-900 transition hover:border-slate-400 hover:bg-slate-100">
                                Ver mais comunicados
                            </a>
                        </div>
                    @endif
                </section>

                <section id="noticias" class="section-fade mx-auto max-w-7xl px-6 py-6 lg:px-10">
                    <div class="mb-8">
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">Notícias e posts</p>
                        <h2 class="mt-2 text-lg font-bold tracking-tight text-slate-950 sm:text-[1.65rem]">Vida escolar, eventos e projectos em destaque</h2>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-3">
                        @foreach ($news as $index => $post)
                            <article class="overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
                                <div class="relative h-52 overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br {{ ['from-[#1f3a56] via-[#274665] to-[#4b7ca6]', 'from-[#153c5a] via-[#205b70] to-[#58a6b8]', 'from-[#243b55] via-[#375c7f] to-[#d6a528]'][$index % 3] }}"></div>
                                    <div class="absolute inset-0 opacity-20" style="background-image: url('https://images.unsplash.com/photo-1519452575417-564c1401ecc0?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center;"></div>
                                    <div class="absolute left-6 top-6 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-white">{{ $post['badge'] }}</div>
                                </div>
                                <div class="p-6">
                                    <p class="text-sm text-slate-500">{{ $post['date'] }}</p>
                                    <h3 class="mt-3 text-xl font-semibold text-slate-950">{{ $post['title'] }}</h3>
                                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $post['summary'] }}</p>
                                    <a href="{{ route('public.news') }}" class="mt-5 inline-flex text-sm font-semibold text-cyan-700 transition hover:text-cyan-900">Ler mais</a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($hasMoreNews)
                        <div class="mt-8 flex justify-center">
                            <a href="{{ route('public.news') }}" class="rounded-sm border border-slate-300 px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-slate-900 transition hover:border-slate-400 hover:bg-slate-100">
                                Ver mais notícias
                            </a>
                        </div>
                    @endif
                </section>

                <section id="contactos" class="section-fade mx-auto max-w-7xl px-6 py-6 lg:px-10">
                    <div class="mx-auto max-w-4xl rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">Contactos</p>
                        <h2 class="mt-2 text-lg font-bold tracking-tight text-slate-950 sm:text-[1.65rem]">Formulário de contacto</h2>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">Envia a tua dúvida, pedido de informação ou questão administrativa. A equipa da escola responderá através dos contactos indicados.</p>

                        @if (session('contact_status'))
                            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                {{ session('contact_status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 grid gap-4 md:grid-cols-2">
                            @csrf
                            <div>
                                <input name="name" type="text" value="{{ old('name') }}" placeholder="Nome completo" class="block w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-cyan-600 focus:ring-cyan-600">
                                @error('name')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="block w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-cyan-600 focus:ring-cyan-600">
                                @error('email')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <input name="subject" type="text" value="{{ old('subject') }}" placeholder="Assunto" class="block w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-cyan-600 focus:ring-cyan-600">
                                @error('subject')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <textarea name="message" rows="6" placeholder="Escreve a tua mensagem" class="block w-full rounded-2xl border-slate-300 bg-slate-50 px-4 py-3 text-sm focus:border-cyan-600 focus:ring-cyan-600">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="md:col-span-2">
                                <button class="rounded-sm bg-[#f4b400] px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-slate-950 transition hover:bg-[#ffd25c]">
                                    Enviar mensagem
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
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
