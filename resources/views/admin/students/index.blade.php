<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Cadastro',
            'title' => 'Alunos',
            'description' => 'Consulta, cria, atualiza e desativa alunos da escola.',
            'action' => new \Illuminate\Support\HtmlString('<a href="'.route('admin.students.create').'" class="inline-flex rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Novo aluno</a>'),
        ])
    </x-slot>

    <div class="space-y-6">
        @include('admin.partials.flash')

        <form method="GET" class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row">
                <x-text-input name="search" type="text" class="block w-full" :value="request('search')" placeholder="Pesquisar por nome, número ou encarregado" />
                <button class="rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white">Pesquisar</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Aluno</th>
                        <th class="px-6 py-4 font-medium">Número</th>
                        <th class="px-6 py-4 font-medium">Encarregado</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $student->name }}</p>
                                <p class="text-slate-500">{{ $student->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $student->student_number }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $student->guardian_name ?: 'Sem encarregado' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $student->is_active ? 'Ativo' : 'Inativo' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.students.edit', $student) }}" class="text-cyan-700 hover:text-cyan-900">Editar</a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800">Desativar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Ainda não existem alunos registados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $students->links() }}
    </div>
</x-app-layout>
