<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', ['eyebrow' => 'Organização', 'title' => 'Nova turma', 'description' => 'Cria uma turma e associa o respetivo ano letivo e professor diretor.'])
    </x-slot>

    <form method="POST" action="{{ route('admin.school-classes.store') }}" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('admin.school-classes._form')
    </form>
</x-app-layout>
