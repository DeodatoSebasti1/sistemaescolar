<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\AcademicYear;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments.index', [
            'payments' => Payment::query()
                ->with(['student', 'academicYear'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.payments.create', [
            'payment' => new Payment(),
            'students' => Student::query()->where('is_active', true)->orderBy('name')->get(),
            'academicYears' => AcademicYear::query()->where('is_active', true)->orderByDesc('start_date')->get(),
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        Payment::create($this->normalizePaymentData($request->validated()));

        return redirect()->route('admin.payments.index')->with('status', 'Pagamento registado com sucesso.');
    }

    public function edit(Payment $payment): View
    {
        return view('admin.payments.edit', [
            'payment' => $payment,
            'students' => Student::query()->where('is_active', true)->orderBy('name')->get(),
            'academicYears' => AcademicYear::query()->where('is_active', true)->orderByDesc('start_date')->get(),
        ]);
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $payment->update($this->normalizePaymentData($request->validated()));

        return redirect()->route('admin.payments.index')->with('status', 'Pagamento atualizado com sucesso.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')->with('status', 'Pagamento removido.');
    }

    private function normalizePaymentData(array $data): array
    {
        $data['discount'] = $data['discount'] ?? 0;
        $data['fine'] = $data['fine'] ?? 0;
        $data['paid_amount'] = $data['paid_amount'] ?? 0;

        $balance = (float) $data['amount'] - (float) $data['discount'] + (float) $data['fine'] - (float) $data['paid_amount'];

        $data['status'] = $balance <= 0
            ? 'paid'
            : ((float) $data['paid_amount'] > 0 ? 'partial' : $data['status']);

        $data['paid_at'] = $data['status'] === 'paid'
            ? ($data['paid_at'] ?? now())
            : $data['paid_at'];

        return $data;
    }
}
