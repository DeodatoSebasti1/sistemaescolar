<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@escola.test'],
            [
                'name' => 'Administrador Geral',
                'role' => User::ROLE_ADMIN,
                'phone' => '900000001',
                'password' => Hash::make('password'),
            ],
        );

        $teacherUser = User::query()->updateOrCreate(
            ['email' => 'professor@escola.test'],
            [
                'name' => 'Ana Docente',
                'role' => User::ROLE_TEACHER,
                'phone' => '900000002',
                'password' => Hash::make('password'),
            ],
        );

        $studentUser = User::query()->updateOrCreate(
            ['email' => 'aluno@escola.test'],
            [
                'name' => 'Carlos Estudante',
                'role' => User::ROLE_STUDENT,
                'phone' => '900000003',
                'password' => Hash::make('password'),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'encarregado@escola.test'],
            [
                'name' => 'Maria Encarregada',
                'role' => User::ROLE_GUARDIAN,
                'phone' => '900000004',
                'password' => Hash::make('password'),
            ],
        );

        $academicYear = AcademicYear::query()->updateOrCreate(
            ['name' => '2026/2027'],
            [
                'start_date' => '2026-09-01',
                'end_date' => '2027-07-31',
                'is_current' => true,
                'is_active' => true,
            ],
        );

        $teacher = Teacher::query()->updateOrCreate(
            ['employee_number' => 'PRF-001'],
            [
                'user_id' => $teacherUser->id,
                'name' => 'Ana Docente',
                'email' => 'professor@escola.test',
                'phone' => '900000002',
                'qualification' => 'Licenciatura em Matemática',
                'specialization' => 'Matemática',
                'hire_date' => '2024-01-10',
                'is_active' => true,
            ],
        );

        $class = SchoolClass::query()->updateOrCreate(
            ['name' => '10A', 'academic_year_id' => $academicYear->id],
            [
                'grade_level' => '10ª Classe',
                'course_name' => 'Ciências Físicas e Biológicas',
                'shift' => 'morning',
                'room' => 'Sala 4',
                'capacity' => 35,
                'homeroom_teacher_id' => $teacher->id,
                'is_active' => true,
            ],
        );

        Subject::query()->updateOrCreate(
            ['code' => 'MAT-10A'],
            [
                'name' => 'Matemática',
                'school_class_id' => $class->id,
                'teacher_id' => $teacher->id,
                'period' => 'annual',
                'is_active' => true,
            ],
        );

        $student = Student::query()->updateOrCreate(
            ['student_number' => 'ALN-001'],
            [
                'user_id' => $studentUser->id,
                'name' => 'Carlos Estudante',
                'email' => 'aluno@escola.test',
                'date_of_birth' => '2010-04-12',
                'gender' => 'male',
                'phone' => '900000003',
                'guardian_name' => 'Maria Encarregada',
                'guardian_email' => 'encarregado@escola.test',
                'guardian_phone' => '900000004',
                'is_active' => true,
            ],
        );

        Enrollment::query()->updateOrCreate(
            [
                'student_id' => $student->id,
                'school_class_id' => $class->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'status' => 'active',
                'enrolled_at' => '2026-09-05',
            ],
        );

        Payment::query()->updateOrCreate(
            ['student_id' => $student->id, 'reference_month' => 'Setembro 2026'],
            [
                'academic_year_id' => $academicYear->id,
                'due_date' => '2026-09-10',
                'amount' => 35000,
                'discount' => 0,
                'fine' => 0,
                'paid_amount' => 15000,
                'status' => 'partial',
            ],
        );

        collect([
            [
                'title' => 'Bem-vindos ao novo ano letivo',
                'body' => 'A plataforma institucional já está preparada para publicar avisos, comunicados e informação académica relevante para toda a comunidade escolar.',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Entrega de documentos pendentes',
                'body' => 'Os encarregados com processos incompletos devem regularizar a entrega de documentos na secretaria dentro do prazo definido pela escola.',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Prazo de pagamento de propinas',
                'body' => 'As propinas e emolumentos administrativos devem ser regularizados até ao dia 10 de cada mês para evitar constrangimentos no processo escolar.',
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Reunião geral de pais e encarregados',
                'body' => 'A direção da escola convida todos os encarregados para uma reunião de alinhamento pedagógico e administrativo no início do trimestre.',
                'published_at' => now()->subDays(11),
            ],
            [
                'title' => 'Alteração temporária de horário',
                'body' => 'Algumas turmas terão ajuste de horário durante a semana de avaliações. A consulta detalhada será feita através dos comunicados internos.',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Suspensão de aulas para atividade institucional',
                'body' => 'A escola informa que haverá suspensão pontual de aulas numa data específica devido a uma atividade institucional de caráter obrigatório.',
                'published_at' => now()->subDays(18),
            ],
        ])->each(function (array $announcement) use ($admin): void {
            Announcement::query()->updateOrCreate(
                ['title' => $announcement['title']],
                [
                    'body' => $announcement['body'],
                    'audience' => 'all',
                    'user_id' => $admin->id,
                    'published_at' => $announcement['published_at'],
                    'is_active' => true,
                ],
            );
        });
    }
}
