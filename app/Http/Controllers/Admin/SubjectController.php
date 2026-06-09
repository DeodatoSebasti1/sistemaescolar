<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        return view('admin.subjects.index', [
            'subjects' => Subject::query()->with(['schoolClass', 'teacher'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.subjects.create', [
            'subject' => new Subject(),
            'schoolClasses' => SchoolClass::query()->where('is_active', true)->orderBy('name')->get(),
            'teachers' => Teacher::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        Subject::create($request->validated());

        return redirect()->route('admin.subjects.index')->with('status', 'Disciplina criada com sucesso.');
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', [
            'subject' => $subject,
            'schoolClasses' => SchoolClass::query()->where('is_active', true)->orderBy('name')->get(),
            'teachers' => Teacher::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index')->with('status', 'Disciplina atualizada com sucesso.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->update(['is_active' => false]);

        return redirect()->route('admin.subjects.index')->with('status', 'Disciplina desativada.');
    }
}
