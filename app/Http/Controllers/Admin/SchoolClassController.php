<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSchoolClassRequest;
use App\Http\Requests\UpdateSchoolClassRequest;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        return view('admin.school-classes.index', [
            'schoolClasses' => SchoolClass::query()
                ->with(['academicYear', 'homeroomTeacher'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.school-classes.create', [
            'schoolClass' => new SchoolClass(),
            'academicYears' => AcademicYear::query()->where('is_active', true)->orderByDesc('start_date')->get(),
            'teachers' => Teacher::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        SchoolClass::create($request->validated());

        return redirect()->route('admin.school-classes.index')->with('status', 'Turma criada com sucesso.');
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('admin.school-classes.edit', [
            'schoolClass' => $schoolClass,
            'academicYears' => AcademicYear::query()->where('is_active', true)->orderByDesc('start_date')->get(),
            'teachers' => Teacher::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->update($request->validated());

        return redirect()->route('admin.school-classes.index')->with('status', 'Turma atualizada com sucesso.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->update(['is_active' => false]);

        return redirect()->route('admin.school-classes.index')->with('status', 'Turma desativada.');
    }
}
