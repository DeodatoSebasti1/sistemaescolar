<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Cadastro', 'title' => 'Editar professor', 'description' => 'Atualiza dados profissionais e estado do docente.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.teachers._form')
    </form>
</x-app-layout>
