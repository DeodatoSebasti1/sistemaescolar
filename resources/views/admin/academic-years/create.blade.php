<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Configuração',
            'title' => 'Novo ano letivo',
            'description' => 'Cria a base temporal que organiza turmas, matrículas e pagamentos.',
        ])
    </x-slot>

    <form method="POST" action="{{ route('admin.academic-years.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.academic-years._form')
    </form>
</x-app-layout>
