<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $currentYear = AcademicYear::query()
            ->where('is_current', true)
            ->orWhere('is_active', true)
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->first();

        $studentCount = Student::query()->where('is_active', true)->count();
        $teacherCount = Teacher::query()->where('is_active', true)->count();
        $classCount = SchoolClass::query()->where('is_active', true)->count();

        $paymentStatusCounts = [
            'Pendente' => Payment::query()->where('status', 'pending')->count(),
            'Parcial' => Payment::query()->where('status', 'partial')->count(),
            'Pago' => Payment::query()->where('status', 'paid')->count(),
            'Em dívida' => Payment::query()->where('status', 'overdue')->count(),
        ];

        $totalPayments = max(array_sum($paymentStatusCounts), 1);

        return view('admin.reports.index', [
            'currentYear' => $currentYear,
            'summaryCards' => [
                [
                    'label' => 'Alunos ativos',
                    'value' => $studentCount,
                    'href' => route('admin.students.index'),
                    'description' => 'Lista completa de alunos registados e ativos.',
                ],
                [
                    'label' => 'Professores ativos',
                    'value' => $teacherCount,
                    'href' => route('admin.teachers.index'),
                    'description' => 'Quadro docente disponível na instituição.',
                ],
                [
                    'label' => 'Turmas ativas',
                    'value' => $classCount,
                    'href' => route('admin.school-classes.index'),
                    'description' => 'Turmas em funcionamento no ano letivo.',
                ],
                [
                    'label' => 'Matrículas ativas',
                    'value' => Enrollment::query()->where('status', 'active')->count(),
                    'href' => route('admin.enrollments.index'),
                    'description' => 'Matrículas formalizadas e em vigor.',
                ],
            ],
            'paymentChart' => collect($paymentStatusCounts)->map(function (int $count, string $label) use ($totalPayments) {
                return [
                    'label' => $label,
                    'count' => $count,
                    'percentage' => (int) round(($count / $totalPayments) * 100),
                ];
            })->values(),
            'classDistribution' => SchoolClass::query()
                ->withCount('enrollments')
                ->where('is_active', true)
                ->orderByDesc('enrollments_count')
                ->limit(6)
                ->get()
                ->map(function (SchoolClass $class) {
                    $capacity = max($class->capacity, 1);

                    return [
                        'label' => $class->name,
                        'students' => $class->enrollments_count,
                        'capacity' => $class->capacity,
                        'occupancy' => (int) min(round(($class->enrollments_count / $capacity) * 100), 100),
                    ];
                }),
            'quickReports' => [
                [
                    'title' => 'Pagamentos pendentes',
                    'description' => 'Consulta rapidamente cobranças em aberto e valores por regularizar.',
                    'href' => route('admin.payments.index'),
                ],
                [
                    'title' => 'Matrículas por turma',
                    'description' => 'Navega pelas matrículas e confirma a distribuição dos alunos.',
                    'href' => route('admin.enrollments.index'),
                ],
                [
                    'title' => 'Cadastro de alunos',
                    'description' => 'Revisa dados cadastrais, encarregados e estado dos alunos.',
                    'href' => route('admin.students.index'),
                ],
                [
                    'title' => 'Cadastro de professores',
                    'description' => 'Acompanha especialidades, códigos internos e disponibilidade docente.',
                    'href' => route('admin.teachers.index'),
                ],
            ],
        ]);
    }
}
