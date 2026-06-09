<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Currículo',
            'title' => 'Disciplinas',
            'description' => 'Associa disciplinas às turmas e aos professores responsáveis.',
            'action' => new \Illuminate\Support\HtmlString('<a href="'.route('admin.subjects.create').'" class="inline-flex rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Nova disciplina</a>'),
        ])
    </x-slot>

    <div class="space-y-6">
        @include('admin.partials.flash')

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Disciplina</th>
                        <th class="px-6 py-4 font-medium">Turma</th>
                        <th class="px-6 py-4 font-medium">Professor</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($subjects as $subject)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $subject->name }}</p>
                                <p class="text-slate-500">{{ $subject->code }} • {{ \App\Models\Subject::PERIODS[$subject->period] ?? $subject->period }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $subject->schoolClass?->name ?: 'Sem turma' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $subject->teacher?->name ?: 'Sem professor' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $subject->is_active ? 'Ativa' : 'Inativa' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="text-cyan-700 hover:text-cyan-900">Editar</a>
                                    <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800">Desativar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Ainda não existem disciplinas registadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $subjects->links() }}
    </div>
</x-app-layout>
