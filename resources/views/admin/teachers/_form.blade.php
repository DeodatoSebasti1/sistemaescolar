<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nome completo" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $teacher->name)" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="employee_number" value="Código interno" />
        <x-text-input id="employee_number" name="employee_number" type="text" class="mt-1 block w-full" :value="old('employee_number', $teacher->employee_number)" required />
        <x-input-error class="mt-2" :messages="$errors->get('employee_number')" />
    </div>
    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $teacher->email)" />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>
    <div>
        <x-input-label for="phone" value="Telefone" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $teacher->phone)" />
        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
    </div>
    <div>
        <x-input-label for="qualification" value="Qualificação" />
        <x-text-input id="qualification" name="qualification" type="text" class="mt-1 block w-full" :value="old('qualification', $teacher->qualification)" />
        <x-input-error class="mt-2" :messages="$errors->get('qualification')" />
    </div>
    <div>
        <x-input-label for="specialization" value="Especialidade" />
        <x-text-input id="specialization" name="specialization" type="text" class="mt-1 block w-full" :value="old('specialization', $teacher->specialization)" />
        <x-input-error class="mt-2" :messages="$errors->get('specialization')" />
    </div>
    <div>
        <x-input-label for="hire_date" value="Data de admissão" />
        <x-text-input id="hire_date" name="hire_date" type="date" class="mt-1 block w-full" :value="old('hire_date', optional($teacher->hire_date)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('hire_date')" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="address" value="Morada" />
        <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300">{{ old('address', $teacher->address) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('address')" />
    </div>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-slate-700">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $teacher->is_active ?? true))>
    Professor ativo
</label>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.teachers.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
