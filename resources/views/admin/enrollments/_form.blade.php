<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="student_id" value="Aluno" />
        <select id="student_id" name="student_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected((string) old('student_id', $enrollment->student_id) === (string) $student->id)>{{ $student->name }} ({{ $student->student_number }})</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
    </div>
    <div>
        <x-input-label for="school_class_id" value="Turma" />
        <select id="school_class_id" name="school_class_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach ($schoolClasses as $schoolClass)
                <option value="{{ $schoolClass->id }}" @selected((string) old('school_class_id', $enrollment->school_class_id) === (string) $schoolClass->id)>{{ $schoolClass->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('school_class_id')" />
    </div>
    <div>
        <x-input-label for="academic_year_id" value="Ano letivo" />
        <select id="academic_year_id" name="academic_year_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach ($academicYears as $academicYear)
                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $enrollment->academic_year_id) === (string) $academicYear->id)>{{ $academicYear->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('academic_year_id')" />
    </div>
    <div>
        <x-input-label for="status" value="Estado" />
        <select id="status" name="status" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach (\App\Models\Enrollment::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $enrollment->status ?: 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
    <div>
        <x-input-label for="enrolled_at" value="Data da matrícula" />
        <x-text-input id="enrolled_at" name="enrolled_at" type="date" class="mt-1 block w-full" :value="old('enrolled_at', optional($enrollment->enrolled_at)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('enrolled_at')" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="notes" value="Notas" />
        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300">{{ old('notes', $enrollment->notes) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
    </div>
</div>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.enrollments.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
