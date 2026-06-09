<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Organização',
            'title' => 'Turmas',
            'description' => 'Estrutura as turmas por classe, curso, turno e ano letivo.',
            'action' => new \Illuminate\Support\HtmlString('<a href="'.route('admin.school-classes.create').'" class="inline-flex rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Nova turma</a>'),
        ])
    </x-slot>

    <div class="space-y-6">
        @include('admin.partials.flash')

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Turma</th>
                        <th class="px-6 py-4 font-medium">Ano letivo</th>
                        <th class="px-6 py-4 font-medium">Diretor</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($schoolClasses as $schoolClass)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-900">{{ $schoolClass->name }}</p>
                                <p class="text-slate-500">{{ $schoolClass->grade_level }} • {{ $schoolClass->course_name ?: 'Sem curso' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $schoolClass->academicYear?->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $schoolClass->homeroomTeacher?->name ?: 'Não definido' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $schoolClass->is_active ? 'Ativa' : 'Inativa' }}</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.school-classes.edit', $schoolClass) }}" class="text-cyan-700 hover:text-cyan-900">Editar</a>
                                    <form method="POST" action="{{ route('admin.school-classes.destroy', $schoolClass) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800">Desativar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Ainda não existem turmas registadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $schoolClasses->links() }}
    </div>
</x-app-layout>
