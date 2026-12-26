<?php

namespace App\Http\Controllers\Admin;

use App\Application\FiscalYear\ActivateFiscalYear;
use App\Application\FiscalYear\CreateFiscalYear;
use App\Http\Controllers\Controller;
use App\Http\Support\SelectedFiscalYear;
use App\Models\AcademyRecord;
use App\Models\FiscalYearRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class FiscalYearController extends Controller
{
    public function index(Request $request, SelectedFiscalYear $selected): View
    {
        $years = $selected->all();
        $current = $years->firstWhere('id', $request->integer('ta')) ?? $selected->current();
        $academies = $current?->academies()->withCount(['trainings', 'indicators'])->get();

        return view('fiscal-years.index', [
            'years' => $years,
            'current' => $current,
            'academies' => $academies,
            'activeCodes' => AcademyRecord::query()->where('is_active', true)->orderBy('code')->get()->groupBy('fiscal_year_id'),
            'adding' => $request->boolean('tambah'),
            'addingAcademy' => $request->boolean('tambah-akademi'),
            'editingAcademy' => $academies?->firstWhere('id', $request->integer('ubah-akademi')),
        ]);
    }

    public function store(Request $request, CreateFiscalYear $create): RedirectResponse
    {
        $data = $request->validate([
            'year' => ['required', 'integer'],
            'copy_from' => ['nullable', 'integer'],
        ], [], ['year' => 'tahun', 'copy_from' => 'sumber akademi']);

        $id = $create->handle(
            (int) $request->user()?->getAuthIdentifier(),
            (int) $data['year'],
            isset($data['copy_from']) ? (int) $data['copy_from'] : null,
        );

        return redirect()->route('fiscal-years.index', ['ta' => $id])->with('success', 'Tahun anggaran ditambahkan.');
    }

    public function activate(Request $request, FiscalYearRecord $fiscalYear, ActivateFiscalYear $activate): RedirectResponse
    {
        $activate->handle((int) $request->user()?->getAuthIdentifier(), $fiscalYear->id);

        return redirect()->route('fiscal-years.index', ['ta' => $fiscalYear->id])->with('success', $fiscalYear->label().' diaktifkan.');
    }
}
