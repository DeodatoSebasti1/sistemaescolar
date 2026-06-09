<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Cadastro', 'title' => 'Editar aluno', 'description' => 'Atualiza o perfil, contacto e estado do aluno.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.students.update', $student) }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.students._form')
    </form>
</x-app-layout>
