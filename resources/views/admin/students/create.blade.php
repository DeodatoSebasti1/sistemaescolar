<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Cadastro', 'title' => 'Novo aluno', 'description' => 'Regista os dados principais do aluno e do encarregado de educação.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.students.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.students._form')
    </form>
</x-app-layout>
