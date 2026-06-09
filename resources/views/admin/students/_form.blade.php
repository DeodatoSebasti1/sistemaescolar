<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nome completo" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $student->name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="student_number" value="Número do aluno" />
        <x-text-input id="student_number" name="student_number" type="text" class="mt-1 block w-full" :value="old('student_number', $student->student_number)" required />
        <x-input-error class="mt-2" :messages="$errors->get('student_number')" />
    </div>
    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $student->email)" />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>
    <div>
        <x-input-label for="phone" value="Telefone" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $student->phone)" />
        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
    </div>
    <div>
        <x-input-label for="date_of_birth" value="Data de nascimento" />
        <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" :value="old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('date_of_birth')" />
    </div>
    <div>
        <x-input-label for="gender" value="Género" />
        <select id="gender" name="gender" class="mt-1 block w-full rounded-2xl border-slate-300">
            <option value="">Selecionar</option>
            <option value="male" @selected(old('gender', $student->gender) === 'male')>Masculino</option>
            <option value="female" @selected(old('gender', $student->gender) === 'female')>Feminino</option>
            <option value="other" @selected(old('gender', $student->gender) === 'other')>Outro</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('gender')" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="address" value="Morada" />
        <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300">{{ old('address', $student->address) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('address')" />
    </div>
    <div>
        <x-input-label for="guardian_name" value="Nome do encarregado" />
        <x-text-input id="guardian_name" name="guardian_name" type="text" class="mt-1 block w-full" :value="old('guardian_name', $student->guardian_name)" />
        <x-input-error class="mt-2" :messages="$errors->get('guardian_name')" />
    </div>
    <div>
        <x-input-label for="guardian_email" value="Email do encarregado" />
        <x-text-input id="guardian_email" name="guardian_email" type="email" class="mt-1 block w-full" :value="old('guardian_email', $student->guardian_email)" />
        <x-input-error class="mt-2" :messages="$errors->get('guardian_email')" />
    </div>
    <div>
        <x-input-label for="guardian_phone" value="Telefone do encarregado" />
        <x-text-input id="guardian_phone" name="guardian_phone" type="text" class="mt-1 block w-full" :value="old('guardian_phone', $student->guardian_phone)" />
        <x-input-error class="mt-2" :messages="$errors->get('guardian_phone')" />
    </div>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-slate-700">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $student->is_active ?? true))>
    Aluno ativo
</label>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.students.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
