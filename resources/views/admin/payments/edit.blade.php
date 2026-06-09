<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Financeiro', 'title' => 'Editar pagamento', 'description' => 'Atualiza valores, descontos, multas e situação de cobrança.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.payments._form')
    </form>
</x-app-layout>
