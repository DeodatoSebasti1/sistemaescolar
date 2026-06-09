<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Financeiro',
            'title' => 'Pagamentos',
            'description' => 'Regista mensalidades, descontos, multas e situação de cobrança.',
            'action' => new \Illuminate\Support\HtmlString('<a href="'.route('admin.payments.create').'" class="inline-flex rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Novo pagamento</a>'),
        ])
    </x-slot>

    <div class="space-y-6">
        @include('admin.partials.flash')

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Aluno</th>
                        <th class="px-6 py-4 font-medium">Referência</th>
                        <th class="px-6 py-4 font-medium">Valor</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $payment->student?->name }}</p>
                                <p class="text-slate-500">{{ $payment->academicYear?->name }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $payment->reference_month }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ number_format($payment->amount, 2, ',', '.') }} Kz</td>
                            <td class="px-6 py-4 text-slate-600">{{ \App\Models\Payment::STATUSES[$payment->status] ?? $payment->status }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.payments.edit', $payment) }}" class="text-cyan-700 hover:text-cyan-900">Editar</a>
                                    <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800">Remover</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Ainda não existem pagamentos registados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $payments->links() }}
    </div>
</x-app-layout>
