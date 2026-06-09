<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $currentYear = AcademicYear::query()
            ->where('is_current', true)
            ->orWhere('is_active', true)
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->first();

        $dashboard = match ($user->role) {
            User::ROLE_ADMIN, User::ROLE_SECRETARY => $this->adminDashboard($currentYear),
            User::ROLE_TEACHER => $this->teacherDashboard($user),
            User::ROLE_GUARDIAN => $this->guardianDashboard($user),
            default => $this->studentDashboard($user),
        };

        return view('dashboard', [
            'dashboard' => $dashboard,
            'announcements' => $this->announcementsFor($user),
        ]);
    }

    private function adminDashboard(?AcademicYear $currentYear): array
    {
        return [
            'title' => 'Visão geral da escola',
            'subtitle' => $currentYear
                ? 'Ano letivo atual: '.$currentYear->name
                : 'Configura o primeiro ano letivo para começares a organizar os dados.',
            'cards' => [
                ['label' => 'Alunos ativos', 'value' => Student::query()->where('is_active', true)->count(), 'href' => route('admin.students.index')],
                ['label' => 'Professores ativos', 'value' => Teacher::query()->where('is_active', true)->count(), 'href' => route('admin.teachers.index')],
                ['label' => 'Turmas ativas', 'value' => SchoolClass::query()->where('is_active', true)->count(), 'href' => route('admin.school-classes.index')],
                ['label' => 'Pagamentos pendentes', 'value' => Payment::query()->whereIn('status', ['pending', 'partial', 'overdue'])->count(), 'href' => route('admin.payments.index')],
            ],
            'charts' => [
                [
                    'title' => 'Situação financeira',
                    'bars' => $this->statusChartData(),
                ],
                [
                    'title' => 'Ocupação das turmas',
                    'bars' => SchoolClass::query()
                        ->withCount('enrollments')
                        ->where('is_active', true)
                        ->orderByDesc('enrollments_count')
                        ->limit(5)
                        ->get()
                        ->map(function (SchoolClass $class) {
                            $capacity = max($class->capacity, 1);

                            return [
                                'label' => $class->name,
                                'value' => $class->enrollments_count.'/'.$class->capacity,
                                'percentage' => (int) min(round(($class->enrollments_count / $capacity) * 100), 100),
                            ];
                        })
                        ->all(),
                ],
            ],
            'sections' => [
                [
                    'title' => 'Alertas financeiros',
                    'items' => Payment::query()
                        ->with('student')
                        ->whereIn('status', ['pending', 'partial', 'overdue'])
                        ->orderBy('due_date')
                        ->limit(5)
                        ->get()
                        ->map(fn (Payment $payment) => sprintf(
                            '%s - %s (%s)',
                            $payment->student?->name ?? 'Aluno sem nome',
                            number_format($payment->balance, 2, ',', '.').' Kz',
                            Payment::STATUSES[$payment->status] ?? $payment->status,
                        ))
                        ->all(),
                ],
                [
                    'title' => 'Matrículas recentes',
                    'items' => Enrollment::query()
                        ->with(['student', 'schoolClass', 'academicYear'])
                        ->latest()
                        ->limit(5)
                        ->get()
                        ->map(fn (Enrollment $enrollment) => sprintf(
                            '%s em %s (%s)',
                            $enrollment->student?->name ?? 'Aluno',
                            $enrollment->schoolClass?->name ?? 'Turma',
                            $enrollment->academicYear?->name ?? 'Ano letivo',
                        ))
                        ->all(),
                ],
            ],
        ];
    }

    private function teacherDashboard(User $user): array
    {
        $teacher = $user->teacherProfile()->with(['subjects.schoolClass', 'homeroomClasses'])->first();

        if (! $teacher) {
            return $this->emptyDashboard(
                'Painel do professor',
                'A tua conta ainda não está associada a um perfil de professor.',
            );
        }

        $classIds = $teacher->subjects->pluck('school_class_id')->filter()->unique();

        return [
            'title' => 'Painel do professor',
            'subtitle' => 'Acompanha as tuas turmas, disciplinas e prioridades do dia.',
            'cards' => [
                ['label' => 'Disciplinas atribuídas', 'value' => $teacher->subjects->count()],
                ['label' => 'Turmas acompanhadas', 'value' => $classIds->count() + $teacher->homeroomClasses->count()],
                ['label' => 'Turmas diretoras', 'value' => $teacher->homeroomClasses->count()],
                ['label' => 'Notas por lançar', 'value' => 'Brevemente'],
            ],
            'charts' => [],
            'sections' => [
                [
                    'title' => 'Minhas disciplinas',
                    'items' => $teacher->subjects
                        ->map(fn (Subject $subject) => sprintf(
                            '%s - %s',
                            $subject->name,
                            $subject->schoolClass?->name ?? 'Sem turma',
                        ))
                        ->all(),
                ],
                [
                    'title' => 'Turmas diretoras',
                    'items' => $teacher->homeroomClasses
                        ->map(fn (SchoolClass $class) => sprintf(
                            '%s (%s)',
                            $class->name,
                            SchoolClass::SHIFTS[$class->shift] ?? $class->shift,
                        ))
                        ->all(),
                ],
            ],
        ];
    }

    private function studentDashboard(User $user): array
    {
        $student = $user->studentProfile()->with(['currentEnrollment.schoolClass', 'payments'])->first();

        if (! $student) {
            return $this->emptyDashboard(
                'Painel do aluno',
                'A tua conta ainda não está associada a um perfil de aluno.',
            );
        }

        $pendingPayments = $student->payments->whereIn('status', ['pending', 'partial', 'overdue']);

        return [
            'title' => 'Painel do aluno',
            'subtitle' => 'Consulta a tua situação escolar, financeira e os comunicados mais recentes.',
            'cards' => [
                ['label' => 'Turma atual', 'value' => $student->currentEnrollment?->schoolClass?->name ?? 'Sem turma'],
                ['label' => 'Pagamentos pendentes', 'value' => $pendingPayments->count()],
                ['label' => 'Estado da matrícula', 'value' => Enrollment::STATUSES[$student->currentEnrollment?->status] ?? 'Sem matrícula'],
                ['label' => 'Histórico de faltas', 'value' => 'Brevemente'],
            ],
            'charts' => [],
            'sections' => [
                [
                    'title' => 'Financeiro',
                    'items' => $pendingPayments
                        ->take(5)
                        ->map(fn (Payment $payment) => sprintf(
                            '%s - saldo %s',
                            $payment->reference_month,
                            number_format($payment->balance, 2, ',', '.').' Kz',
                        ))
                        ->all(),
                ],
            ],
        ];
    }

    private function guardianDashboard(User $user): array
    {
        $students = Student::query()
            ->with('currentEnrollment.schoolClass')
            ->where('guardian_email', $user->email)
            ->get();

        return [
            'title' => 'Painel do encarregado',
            'subtitle' => 'Segue os alunos associados ao teu email de contacto.',
            'cards' => [
                ['label' => 'Alunos associados', 'value' => $students->count()],
                ['label' => 'Turmas ativas', 'value' => $students->pluck('currentEnrollment.schoolClass.name')->filter()->unique()->count()],
                ['label' => 'Pagamentos por regularizar', 'value' => Payment::query()->whereHas('student', fn ($query) => $query->where('guardian_email', $user->email))->whereIn('status', ['pending', 'partial', 'overdue'])->count()],
                ['label' => 'Comunicados', 'value' => $this->announcementsFor($user)->count()],
            ],
            'charts' => [],
            'sections' => [
                [
                    'title' => 'Meus alunos',
                    'items' => $students
                        ->map(fn (Student $student) => sprintf(
                            '%s - %s',
                            $student->name,
                            $student->currentEnrollment?->schoolClass?->name ?? 'Sem turma',
                        ))
                        ->all(),
                ],
            ],
        ];
    }

    private function emptyDashboard(string $title, string $subtitle): array
    {
        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'cards' => [],
            'charts' => [],
            'sections' => [],
        ];
    }

    private function statusChartData(): array
    {
        $statuses = [
            'Pendentes' => Payment::query()->where('status', 'pending')->count(),
            'Parciais' => Payment::query()->where('status', 'partial')->count(),
            'Pagos' => Payment::query()->where('status', 'paid')->count(),
            'Em dívida' => Payment::query()->where('status', 'overdue')->count(),
        ];

        $total = max(array_sum($statuses), 1);

        return collect($statuses)->map(fn (int $count, string $label) => [
            'label' => $label,
            'value' => $count,
            'percentage' => (int) round(($count / $total) * 100),
        ])->values()->all();
    }

    private function announcementsFor(User $user): Collection
    {
        $audiences = ['all'];

        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_SECRETARY], true)) {
            $audiences[] = 'admin';
        }

        if ($user->role === User::ROLE_TEACHER) {
            $audiences[] = 'teacher';
        }

        if ($user->role === User::ROLE_STUDENT) {
            $audiences[] = 'student';
        }

        if ($user->role === User::ROLE_GUARDIAN) {
            $audiences[] = 'guardian';
        }

        return Announcement::query()
            ->where('is_active', true)
            ->whereIn('audience', $audiences)
            ->latest('published_at')
            ->limit(5)
            ->get();
    }
}
