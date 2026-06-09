<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Operação', 'title' => 'Nova matrícula', 'description' => 'Associa o aluno à turma e ao ano letivo correto.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.enrollments.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.enrollments._form')
    </form>
</x-app-layout>
