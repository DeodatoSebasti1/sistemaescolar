<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Currículo', 'title' => 'Nova disciplina', 'description' => 'Define a disciplina e a sua associação a turma e professor.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.subjects.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.subjects._form')
    </form>
</x-app-layout>
