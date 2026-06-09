<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-medium uppercase tracking-[0.25em] text-cyan-700">{{ $eyebrow ?? 'Gestão' }}</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
        @isset($description)
            <p class="mt-1 text-sm text-slate-600">{{ $description }}</p>
        @endisset
    </div>

    @isset($action)
        <div>
            {{ $action }}
        </div>
    @endisset
</div>
