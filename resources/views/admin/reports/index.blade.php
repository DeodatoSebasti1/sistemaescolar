<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Relatórios',
            'title' => 'Relatórios e indicadores',
            'description' => $currentYear ? 'Resumo operacional do ano letivo '.$currentYear->name.'.' : 'Indicadores internos para acompanhamento administrativo.',
        ])
    </x-slot>

    <div class="space-y-8">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($summaryCards as $card)
                <a href="{{ $card['href'] }}" class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60 transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $card['value'] }}</p>
                    <p class="mt-3 text-sm text-slate-600">{{ $card['description'] }}</p>
                </a>
            @endforeach
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
                <h2 class="text-lg font-semibold text-slate-900">Estado dos pagamentos</h2>
                <div class="mt-5 space-y-4">
                    @foreach ($paymentChart as $bar)
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">{{ $bar['label'] }}</span>
                                <span class="text-slate-500">{{ $bar['count'] }} registos</span>
                            </div>
                            <div class="h-3 rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-gradient-to-r from-cyan-600 to-slate-900" style="width: {{ $bar['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
                <h2 class="text-lg font-semibold text-slate-900">Ocupação das turmas</h2>
                <div class="mt-5 space-y-4">
                    @forelse ($classDistribution as $bar)
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm">
                                <span class="font-medium text-slate-700">{{ $bar['label'] }}</span>
                                <span class="text-slate-500">{{ $bar['students'] }}/{{ $bar['capacity'] }} alunos</span>
                            </div>
                            <div class="h-3 rounded-full bg-slate-100">
                                <div class="h-3 rounded-full bg-gradient-to-r from-emerald-500 to-cyan-700" style="width: {{ $bar['occupancy'] }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Sem turmas ativas para mostrar.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm shadow-slate-200/60">
            <h2 class="text-lg font-semibold text-slate-900">Relatórios clicáveis</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @foreach ($quickReports as $report)
                    <a href="{{ $report['href'] }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 transition hover:border-cyan-300 hover:bg-cyan-50">
                        <h3 class="font-medium text-slate-900">{{ $report['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $report['description'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>
