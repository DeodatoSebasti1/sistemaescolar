<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="student_id" value="Aluno" />
        <select id="student_id" name="student_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected((string) old('student_id', $payment->student_id) === (string) $student->id)>{{ $student->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('student_id')" />
    </div>
    <div>
        <x-input-label for="academic_year_id" value="Ano letivo" />
        <select id="academic_year_id" name="academic_year_id" class="mt-1 block w-full rounded-2xl border-slate-300">
            <option value="">Selecionar</option>
            @foreach ($academicYears as $academicYear)
                <option value="{{ $academicYear->id }}" @selected((string) old('academic_year_id', $payment->academic_year_id) === (string) $academicYear->id)>{{ $academicYear->name }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('academic_year_id')" />
    </div>
    <div>
        <x-input-label for="reference_month" value="Referência" />
        <x-text-input id="reference_month" name="reference_month" type="text" class="mt-1 block w-full" :value="old('reference_month', $payment->reference_month)" required />
        <x-input-error class="mt-2" :messages="$errors->get('reference_month')" />
    </div>
    <div>
        <x-input-label for="due_date" value="Data limite" />
        <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" :value="old('due_date', optional($payment->due_date)->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
    </div>
    <div>
        <x-input-label for="amount" value="Valor" />
        <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" :value="old('amount', $payment->amount)" required />
        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
    </div>
    <div>
        <x-input-label for="paid_amount" value="Valor pago" />
        <x-text-input id="paid_amount" name="paid_amount" type="number" step="0.01" class="mt-1 block w-full" :value="old('paid_amount', $payment->paid_amount)" />
        <x-input-error class="mt-2" :messages="$errors->get('paid_amount')" />
    </div>
    <div>
        <x-input-label for="discount" value="Desconto" />
        <x-text-input id="discount" name="discount" type="number" step="0.01" class="mt-1 block w-full" :value="old('discount', $payment->discount)" />
        <x-input-error class="mt-2" :messages="$errors->get('discount')" />
    </div>
    <div>
        <x-input-label for="fine" value="Multa" />
        <x-text-input id="fine" name="fine" type="number" step="0.01" class="mt-1 block w-full" :value="old('fine', $payment->fine)" />
        <x-input-error class="mt-2" :messages="$errors->get('fine')" />
    </div>
    <div>
        <x-input-label for="status" value="Estado" />
        <select id="status" name="status" class="mt-1 block w-full rounded-2xl border-slate-300">
            @foreach (\App\Models\Payment::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $payment->status ?: 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>
    <div>
        <x-input-label for="receipt_number" value="Recibo" />
        <x-text-input id="receipt_number" name="receipt_number" type="text" class="mt-1 block w-full" :value="old('receipt_number', $payment->receipt_number)" />
        <x-input-error class="mt-2" :messages="$errors->get('receipt_number')" />
    </div>
    <div>
        <x-input-label for="paid_at" value="Data de pagamento" />
        <x-text-input id="paid_at" name="paid_at" type="date" class="mt-1 block w-full" :value="old('paid_at', optional($payment->paid_at)->format('Y-m-d'))" />
        <x-input-error class="mt-2" :messages="$errors->get('paid_at')" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="notes" value="Notas" />
        <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300">{{ old('notes', $payment->notes) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('notes')" />
    </div>
</div>

<div class="mt-8 flex gap-3">
    <button class="rounded-2xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Guardar</button>
    <a href="{{ route('admin.payments.index') }}" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancelar</a>
</div>
