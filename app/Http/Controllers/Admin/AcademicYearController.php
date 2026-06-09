<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAcademicYearRequest;
use App\Http\Requests\UpdateAcademicYearRequest;
use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AcademicYearController extends Controller
{
    public function index(): View
    {
        return view('admin.academic-years.index', [
            'academicYears' => AcademicYear::query()->latest('start_date')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.academic-years.create', [
            'academicYear' => new AcademicYear(),
        ]);
    }

    public function store(StoreAcademicYearRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->syncCurrentYearFlag($data);

        AcademicYear::create($data);

        return redirect()->route('admin.academic-years.index')->with('status', 'Ano letivo criado com sucesso.');
    }

    public function edit(AcademicYear $academicYear): View
    {
        return view('admin.academic-years.edit', compact('academicYear'));
    }

    public function update(UpdateAcademicYearRequest $request, AcademicYear $academicYear): RedirectResponse
    {
        $data = $request->validated();
        $this->syncCurrentYearFlag($data, $academicYear->id);
        $academicYear->update($data);

        return redirect()->route('admin.academic-years.index')->with('status', 'Ano letivo atualizado com sucesso.');
    }

    public function destroy(AcademicYear $academicYear): RedirectResponse
    {
        $academicYear->update(['is_active' => false, 'is_current' => false]);

        return redirect()->route('admin.academic-years.index')->with('status', 'Ano letivo desativado.');
    }

    private function syncCurrentYearFlag(array $data, ?int $ignoreId = null): void
    {
        if (($data['is_current'] ?? false) === true) {
            AcademicYear::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->update(['is_current' => false]);
        }
    }
}
