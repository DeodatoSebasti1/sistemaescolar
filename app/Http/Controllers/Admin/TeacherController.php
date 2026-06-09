<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        $search = request('search');

        return view('admin.teachers.index', [
            'teachers' => Teacher::query()
                ->when($search, function ($query, $search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%")
                            ->orWhere('specialization', 'like', "%{$search}%");
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.create', [
            'teacher' => new Teacher(),
        ]);
    }

    public function store(StoreTeacherRequest $request): RedirectResponse
    {
        Teacher::create($request->validated());

        return redirect()->route('admin.teachers.index')->with('status', 'Professor criado com sucesso.');
    }

    public function edit(Teacher $teacher): View
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher): RedirectResponse
    {
        $teacher->update($request->validated());

        return redirect()->route('admin.teachers.index')->with('status', 'Professor atualizado com sucesso.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $teacher->update(['is_active' => false]);

        return redirect()->route('admin.teachers.index')->with('status', 'Professor desativado.');
    }
}
