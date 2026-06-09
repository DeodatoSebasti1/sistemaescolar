<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Operação',
            'title' => 'Matrículas',
            'description' => 'Liga alunos, turmas e ano letivo com um estado administrativo claro.',
            'action' => new \Illuminate\Support\HtmlString('<a href="'.route('admin.enrollments.create').'" class="inline-flex rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Nova matrícula</a>'),
        ])
    </x-slot>

    <div class="space-y-6">
        @include('admin.partials.flash')

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Aluno</th>
                        <th class="px-6 py-4 font-medium">Turma</th>
                        <th class="px-6 py-4 font-medium">Ano letivo</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $enrollment->student?->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $enrollment->schoolClass?->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $enrollment->academicYear?->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ \App\Models\Enrollment::STATUSES[$enrollment->status] ?? $enrollment->status }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.enrollments.edit', $enrollment) }}" class="text-cyan-700 hover:text-cyan-900">Editar</a>
                                    <form method="POST" action="{{ route('admin.enrollments.destroy', $enrollment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800">Remover</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Ainda não existem matrículas registadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $enrollments->links() }}
    </div>
</x-app-layout>
