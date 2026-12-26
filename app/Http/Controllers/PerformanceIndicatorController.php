<?php

namespace App\Http\Controllers;

use App\Application\Performance\ManageIndicators;
use App\Domain\Performance\IndicatorUnit;
use App\Domain\Performance\InvalidIndicator;
use App\Domain\Performance\PerformanceIndicator;
use App\Http\Support\RecordedPassing;
use App\Http\Support\SelectedFiscalYear;
use App\Models\AcademyRecord;
use App\Models\PerformanceIndicatorRecord;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Target PK pada tahun anggaran yang sedang dipilih.
 */
final class PerformanceIndicatorController extends Controller
{
    public function __construct(private readonly SelectedFiscalYear $selected, private readonly ManageIndicators $manage) {}

    public function index(Request $request): View
    {
        $year = $this->selected->current();
        $indicators = $year === null ? collect() : PerformanceIndicatorRecord::query()->with('academy')->where('fiscal_year_id', $year->id)->orderBy('id')->get();
        $canManage = $request->user()?->can('manage-organization') === true;
        $editing = $canManage ? $indicators->firstWhere('id', $request->integer('ubah')) : null;
        $showPanel = $year !== null && $canManage && ($editing !== null || $request->boolean('tambah'));

        return view('performance-indicators.index', [
            'year' => $year,
            'indicators' => $indicators,
            'editing' => $editing,
            'showPanel' => $showPanel,
            'academies' => $showPanel ? $year->academies()->get()->filter(fn (AcademyRecord $academy): bool => $academy->is_active || $academy->id === $editing?->academy_id) : collect(),
            'comparisons' => $showPanel ? RecordedPassing::texts($year) : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $year = $this->selected->current() ?? throw new InvalidIndicator('Tambahkan tahun anggaran lebih dahulu.');
        $this->manage->save($this->actorId($request), $this->indicator($request, null, $year->id));

        return redirect()->route('performance-indicators.index')->with('success', 'Indikator ditambahkan.');
    }

    public function update(Request $request, PerformanceIndicatorRecord $indicator): RedirectResponse
    {
        $this->manage->save($this->actorId($request), $this->indicator($request, $indicator->id, $indicator->fiscal_year_id));

        return redirect()->route('performance-indicators.index')->with('success', 'Indikator disimpan.');
    }

    public function destroy(Request $request, PerformanceIndicatorRecord $indicator): RedirectResponse
    {
        $this->manage->remove($this->actorId($request), $indicator->id);

        return redirect()->route('performance-indicators.index')->with('success', 'Indikator dihapus.');
    }

    private function indicator(Request $request, ?int $id, int $fiscalYearId): PerformanceIndicator
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:'.PerformanceIndicator::MAX_NAME],
            'academy_id' => ['nullable', 'integer'],
            'unit' => ['required', Rule::enum(IndicatorUnit::class)],
            'target' => ['nullable', 'numeric', 'decimal:0,2'],
            'realization' => ['nullable', 'numeric', 'decimal:0,2'],
            'data_date' => ['nullable', 'date_format:Y-m-d'],
        ], [], ['name' => 'nama indikator', 'academy_id' => 'akademi', 'unit' => 'satuan', 'realization' => 'realisasi', 'data_date' => 'tanggal data']);

        return new PerformanceIndicator(
            $id,
            $fiscalYearId,
            isset($data['academy_id']) ? (int) $data['academy_id'] : null,
            $data['name'],
            IndicatorUnit::from($data['unit']),
            isset($data['target']) ? (float) $data['target'] : null,
            isset($data['realization']) ? (float) $data['realization'] : null,
            isset($data['data_date']) ? CarbonImmutable::parse($data['data_date']) : null,
        );
    }

    private function actorId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }
}
