<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Organização', 'title' => 'Editar turma', 'description' => 'Atualiza estrutura, lotação e professor responsável.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.school-classes.update', $schoolClass) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.school-classes._form')
    </form>
</x-app-layout>
