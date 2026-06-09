@php
    $user = Auth::user();
    $isAdmin = $user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SECRETARY]);
    $links = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
        ['label' => 'Perfil', 'route' => 'profile.edit', 'active' => request()->routeIs('profile.*')],
    ];

    if ($user->role === \App\Models\User::ROLE_ADMIN) {
        $links = array_merge($links, [
            ['label' => 'Anos letivos', 'route' => 'admin.academic-years.index', 'active' => request()->routeIs('admin.academic-years.*')],
            ['label' => 'Alunos', 'route' => 'admin.students.index', 'active' => request()->routeIs('admin.students.*')],
            ['label' => 'Professores', 'route' => 'admin.teachers.index', 'active' => request()->routeIs('admin.teachers.*')],
            ['label' => 'Turmas', 'route' => 'admin.school-classes.index', 'active' => request()->routeIs('admin.school-classes.*')],
            ['label' => 'Disciplinas', 'route' => 'admin.subjects.index', 'active' => request()->routeIs('admin.subjects.*')],
        ]);
    }

    if ($isAdmin) {
        $links = array_merge($links, [
            ['label' => 'Matrículas', 'route' => 'admin.enrollments.index', 'active' => request()->routeIs('admin.enrollments.*')],
            ['label' => 'Pagamentos', 'route' => 'admin.payments.index', 'active' => request()->routeIs('admin.payments.*')],
            ['label' => 'Relatórios', 'route' => 'admin.reports.index', 'active' => request()->routeIs('admin.reports.*')],
        ]);
    }
@endphp

<nav x-data="{ open: false }">
    <div class="border-b border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur lg:hidden">
        <div class="flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-slate-900">Sistema Escolar</a>
            <button @click="open = ! open" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700">
                Menu
            </button>
        </div>
    </div>

    <aside :class="{'translate-x-0': open, '-translate-x-full': ! open}" class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col border-r border-slate-200 bg-slate-950 text-slate-100 transition-transform duration-200 lg:translate-x-0">
        <div class="border-b border-white/10 px-6 py-6">
            <a href="{{ route('dashboard') }}" class="block text-2xl font-semibold tracking-tight text-white">Sistema Escolar</a>
            <p class="mt-1 text-sm text-slate-400">Gestão simples, organizada e pronta para crescer.</p>
        </div>

        <div class="flex-1 space-y-8 overflow-y-auto px-4 py-6">
            <div class="rounded-2xl bg-white/5 p-4">
                <p class="text-xs uppercase tracking-[0.25em] text-cyan-300">Sessão</p>
                <p class="mt-3 text-lg font-semibold text-white">{{ $user->name }}</p>
                <p class="text-sm text-slate-400">{{ $user->roleLabel() }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
            </div>

            <div>
                <p class="px-3 text-xs uppercase tracking-[0.25em] text-slate-500">Navegação</p>
                <div class="mt-3 space-y-1">
                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}"
                           class="{{ $link['active'] ? 'bg-cyan-400/15 text-cyan-200 ring-1 ring-cyan-300/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center rounded-2xl px-3 py-3 text-sm font-medium transition">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <p class="text-sm text-slate-300">A primeira versão já cobre autenticação, dashboard e gestão base dos dados escolares.</p>
            </div>
        </div>

        <div class="border-t border-white/10 px-4 py-4">
            <div class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="block rounded-2xl px-3 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">
                    Perfil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full rounded-2xl bg-white px-3 py-3 text-left text-sm font-semibold text-slate-900 transition hover:bg-cyan-200">
                        Terminar sessão
                    </button>
                </form>
            </div>
        </div>
    </aside>
</nav>
