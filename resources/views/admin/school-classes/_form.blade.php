<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nome da turma" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $schoolClass->name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="grade_level" value="Classe" />
        <x-text-input id="grade_level" name="grade_level" type="text" class="mt-1 block w-full" :value="old('grade_level', $schoolClass->grade_level)" required />
        <x-input-error class="mt-2" :messages="$errors->get('grade_level')" />
    </div>
    <div>
        <x-input-label for="course_name" value="Curso" />
        <x-text-input id="course_name" name="course_name" type="text" class="mt-1 block w-full" :value="old('course_name', $schoolClass->course_name)" />
        <x-input-error class="mt-2" :messages="$errors->get('course_name')" />
    </div>
    <div>
        <x-input-label for="shift" value="Turno" />
        <select id="shift" name="shift" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach (\App\Models\SchoolClass::SHIFTS as $value => $label)
                <option value="{{ $value }}" @selected(old('shift', $schoolClass->shift) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('shift')" />
    </div>
    <div>
        <x-input-label for="room" value="Sala" />
        <x-text-input id="room" name="room" type="text" class="mt-1 block w-full" :value="old('room', $schoolClass->room)" />
        <x-input-error class="mt-2" :messages="$errors->get('room')" />
    </div>
    <div>
        <x-input-label for="capacity" value="Capacidade" />
        <x-text-input id="capacity" name="capacity" type="number" min="1" class="mt-1 block w-full" :value="old('capacity', $schoolClass->capacity ?: 30)" required />
        <x-input-error class="mt-2" :messages="$errors->get('capacity')" />
    </div>
    <div>
        <x-input-label for="academic_year_id" value="Ano letivo" />
        <select id="academic_year_id" name="academic_year_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach ($academicYears as $academicYear)
                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $schoolClass->academic_year_id) === (string) $academicYear->id)>{{ $academicYear->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('academic_year_id')" />
    </div>
    <div>
        <x-input-label for="homeroom_teacher_id" value="Professor diretor" />
        <select id="homeroom_teacher_id" name="homeroom_teacher_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            <option value="">Selecionar</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected((string) old('homeroom_teacher_id', $schoolClass->homeroom_teacher_id) === (string) $teacher->id)>{{ $teacher->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('homeroom_teacher_id')" />
    </div>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-slate-700">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $schoolClass->is_active ?? true))>
    Turma ativa
</label>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.school-classes.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
