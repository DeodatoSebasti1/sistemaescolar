<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Currículo', 'title' => 'Editar disciplina', 'description' => 'Atualiza o contexto pedagógico da disciplina.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.subjects._form')
    </form>
</x-app-layout>
