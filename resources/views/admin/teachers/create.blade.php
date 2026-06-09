<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Cadastro', 'title' => 'Novo professor', 'description' => 'Regista o perfil do professor para posterior associação a turmas e disciplinas.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.teachers.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.teachers._form')
    </form>
</x-app-layout>
