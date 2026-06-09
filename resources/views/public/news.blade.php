<x-public.layout :page-title="$pageTitle" :current-year="$currentYear">
    <section class="mx-auto max-w-7xl px-6 py-12 lg:px-10">
        <div class="mb-8 max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">Notícias</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Notícias e posts da escola</h1>
            <p class="mt-4 text-sm leading-8 text-slate-600">Eventos, atividades, projetos e destaques académicos da comunidade escolar.</p>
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
                        <h2 class="mt-3 text-xl font-semibold text-slate-950">{{ $post['title'] }}</h2>
                        <p class="mt-3 text-sm leading-7 text-slate-600">{{ $post['body'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-public.layout>
