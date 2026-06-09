<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        return view('admin.enrollments.index', [
            'enrollments' => Enrollment::query()
                ->with(['student', 'schoolClass', 'academicYear'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.enrollments.create', [
            'enrollment' => new Enrollment(),
            'students' => Student::query()->where('is_active', true)->orderBy('name')->get(),
            'schoolClasses' => SchoolClass::query()->where('is_active', true)->orderBy('name')->get(),
            'academicYears' => AcademicYear::query()->where('is_active', true)->orderByDesc('start_date')->get(),
        ]);
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['enrolled_at'] ??= now()->toDateString();

        Enrollment::create($data);

        return redirect()->route('admin.enrollments.index')->with('status', 'Matrícula registada com sucesso.');
    }

    public function edit(Enrollment $enrollment): View
    {
        return view('admin.enrollments.edit', [
            'enrollment' => $enrollment,
            'students' => Student::query()->where('is_active', true)->orderBy('name')->get(),
            'schoolClasses' => SchoolClass::query()->where('is_active', true)->orderBy('name')->get(),
            'academicYears' => AcademicYear::query()->where('is_active', true)->orderByDesc('start_date')->get(),
        ]);
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment): RedirectResponse
    {
        $enrollment->update($request->validated());

        return redirect()->route('admin.enrollments.index')->with('status', 'Matrícula atualizada com sucesso.');
    }

    public function destroy(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return redirect()->route('admin.enrollments.index')->with('status', 'Matrícula removida.');
    }
}
