<x-public.layout :page-title="$pageTitle" :current-year="$currentYear">
    <section class="mx-auto max-w-7xl px-6 py-12 lg:px-10">
        <div class="mb-8 max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">Comunicados</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Todos os comunicados oficiais</h1>
            <p class="mt-4 text-sm leading-8 text-slate-600">Acompanha os avisos institucionais, atualizações administrativas e orientações públicas da escola.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($announcements as $announcement)
                <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full bg-[#f4b400]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-[#b88400]">{{ $announcement['category'] }}</span>
                        <span class="text-sm text-slate-500">{{ $announcement['date'] }}</span>
                    </div>
                    <h2 class="mt-4 text-xl font-semibold text-slate-950">{{ $announcement['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $announcement['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-public.layout>
