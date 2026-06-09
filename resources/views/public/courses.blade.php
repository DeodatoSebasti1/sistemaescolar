<x-public.layout :page-title="$pageTitle" :current-year="$currentYear">
    <section class="mx-auto max-w-7xl px-6 py-12 lg:px-10">
        <div class="mb-8 max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-700">Cursos</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Áreas de formação e acompanhamento académico</h1>
            <p class="mt-4 text-sm leading-8 text-slate-600">Consulta as principais áreas formativas disponibilizadas pela escola e o foco pedagógico de cada percurso.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @foreach ($courses as $course)
                <article class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                    <div class="inline-flex rounded-full bg-[#f4b400]/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-[#b88400]">Curso</div>
                    <h2 class="mt-4 text-xl font-semibold text-slate-950">{{ $course['title'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $course['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>
</x-public.layout>
