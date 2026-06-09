<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Operação', 'title' => 'Editar matrícula', 'description' => 'Atualiza estado e enquadramento escolar da matrícula.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.enrollments._form')
    </form>
</x-app-layout>
