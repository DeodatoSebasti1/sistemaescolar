<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.25em] text-cyan-700">Dashboard</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ $dashboard['title'] }}</h1>
            <p class="mt-1 text-sm text-slate-600">{{ $dashboard['subtitle'] }}</p>
        </div>
    </x-slot>

    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if (! empty($dashboard['cards']))
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($dashboard['cards'] as $card)
                    @if (! empty($card['href']))
                        <a href="{{ $card['href'] }}" class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60 transition hover:-translate-y-0.5 hover:shadow-md">
                            <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $card['value'] }}</p>
                            <p class="mt-3 text-xs font-medium uppercase tracking-[0.2em] text-cyan-700">Abrir detalhe</p>
                        </a>
                    @else
                        <div class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
                            <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $card['value'] }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

        @if (! empty($dashboard['charts']))
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($dashboard['charts'] as $chart)
                    <section class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $chart['title'] }}</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($chart['bars'] as $bar)
                                <div>
                                    <div class="mb-2 flex items-center justify-between text-sm">
                                        <span class="font-medium text-slate-700">{{ $bar['label'] }}</span>
                                        <span class="text-slate-500">{{ $bar['value'] }}</span>
                                    </div>
                                    <div class="h-3 rounded-full bg-slate-100">
                                        <div class="h-3 rounded-full bg-gradient-to-r from-cyan-600 to-slate-900" style="width: {{ $bar['percentage'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

        <div class="grid gap-6 xl:grid-cols-[1.3fr_0.9fr]">
            <div class="space-y-6">
                @forelse ($dashboard['sections'] as $section)
                    <section class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $section['title'] }}</h2>
                        <div class="mt-4 space-y-3">
                            @forelse ($section['items'] as $item)
                                <div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-700">{{ $item }}</div>
                            @empty
                                <p class="text-sm text-slate-500">Sem registos disponíveis.</p>
                            @endforelse
                        </div>
                    </section>
                @empty
                    <section class="rounded-3xl border border-dashed border-slate-300 bg-white/70 p-6 text-sm text-slate-600">
                        Ainda não há dados suficientes para preencher este painel.
                    </section>
                @endforelse
            </div>

            <section class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
                <h2 class="text-lg font-semibold text-slate-900">Comunicados</h2>
                <div class="mt-4 space-y-4">
                    @forelse ($announcements as $announcement)
                        <article class="rounded-2xl bg-slate-50 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-medium text-slate-900">{{ $announcement->title }}</h3>
                                <span class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ \App\Models\Announcement::AUDIENCES[$announcement->audience] ?? $announcement->audience }}</span>
                            </div>
                            <p class="mt-2 text-sm text-slate-600">{{ $announcement->body }}</p>
                        </article>
                    @empty
                        <p class="text-sm text-slate-500">Sem comunicados publicados.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
