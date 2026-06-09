<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Configuração',
            'title' => 'Editar ano letivo',
            'description' => 'Atualiza datas e estado operacional do período escolar.',
        ])
    </x-slot>

    <form method="POST" action="{{ route('admin.academic-years.update', $academicYear) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.academic-years._form')
    </form>
</x-app-layout>
