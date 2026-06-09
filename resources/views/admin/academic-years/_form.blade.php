<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nome" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $academicYear->name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="start_date" value="Início" />
            <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" :value="old('start_date', optional($academicYear->start_date)->format('Y-m-d'))" required />
            <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
        </div>
        <div>
            <x-input-label for="end_date" value="Fim" />
            <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" :value="old('end_date', optional($academicYear->end_date)->format('Y-m-d'))" required />
            <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
        </div>
    </div>
</div>

<div class="mt-6 flex flex-wrap gap-6">
    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="hidden" name="is_current" value="0">
        <input type="checkbox" name="is_current" value="1" class="rounded border-slate-300" @checked(old('is_current', $academicYear->is_current))>
        Definir como ano letivo atual
    </label>

    <label class="flex items-center gap-2 text-sm text-slate-700">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $academicYear->is_active ?? true))>
        Ativo
    </label>
</div>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.academic-years.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
