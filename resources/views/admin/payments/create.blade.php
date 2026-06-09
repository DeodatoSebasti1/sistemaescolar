<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Financeiro', 'title' => 'Novo pagamento', 'description' => 'Regista um valor a cobrar e o respetivo estado de liquidação.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.payments.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.payments._form')
    </form>
</x-app-layout>
