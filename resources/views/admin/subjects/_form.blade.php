<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nome da disciplina" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $subject->name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="code" value="Código" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code', $subject->code)" required />
        <x-input-error class="mt-2" :messages="$errors->get('code')" />
    </div>
    <div>
        <x-input-label for="school_class_id" value="Turma" />
        <select id="school_class_id" name="school_class_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            <option value="">Selecionar</option>
            @foreach ($schoolClasses as $schoolClass)
                <option value="{{ $schoolClass->id }}" @selected((string) old('school_class_id', $subject->school_class_id) === (string) $schoolClass->id)>{{ $schoolClass->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('school_class_id')" />
    </div>
    <div>
        <x-input-label for="teacher_id" value="Professor" />
        <select id="teacher_id" name="teacher_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            <option value="">Selecionar</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $subject->teacher_id) === (string) $teacher->id)>{{ $teacher->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('teacher_id')" />
    </div>
    <div>
        <x-input-label for="period" value="Período" />
        <select id="period" name="period" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach (\App\Models\Subject::PERIODS as $value => $label)
                <option value="{{ $value }}" @selected(old('period', $subject->period ?: 'annual') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('period')" />
    </div>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-slate-700">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $subject->is_active ?? true))>
    Disciplina ativa
</label>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.subjects.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
