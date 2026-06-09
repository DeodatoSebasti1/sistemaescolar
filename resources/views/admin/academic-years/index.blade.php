<x-app-layout>
    <x-slot name="header">
        @include('admin.partials.page-header', [
            'eyebrow' => 'Configuração',
            'title' => 'Anos letivos',
            'description' => 'Define os períodos escolares ativos e qual deles está em uso no dashboard.',
            'action' => new \Illuminate\Support\HtmlString('<a href="'.route('admin.academic-years.create').'" class="inline-flex rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-700">Novo ano letivo</a>'),
        ])
    </x-slot>

    <div class="space-y-6">
        @include('admin.partials.flash')

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Nome</th>
                        <th class="px-6 py-4 font-medium">Período</th>
                        <th class="px-6 py-4 font-medium">Estado</th>
                        <th class="px-6 py-4 font-medium text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($academicYears as $academicYear)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $academicYear->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $academicYear->start_date->format('d/m/Y') }} - {{ $academicYear->end_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $academicYear->is_current ? 'Atual' : 'Arquivo' }}
                                @if (! $academicYear->is_active)
                                    / Inativo
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.academic-years.edit', $academicYear) }}" class="text-cyan-700 hover:text-cyan-900">Editar</a>
                                    <form method="POST" action="{{ route('admin.academic-years.destroy', $academicYear) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-rose-600 hover:text-rose-800">Desativar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">Ainda não existem anos letivos registados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $academicYears->links() }}
    </div>
</x-app-layout>
