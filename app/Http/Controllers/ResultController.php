<?php

namespace App\Http\Controllers;

use App\Application\Result\RecordResult;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Shared\WorkRegion;
use App\Http\Requests\ResultRequest;
use App\Http\Support\SelectedFiscalYear;
use App\Models\AcademyRecord;
use App\Models\TrainingRecord;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Hasil peserta: daftar pelatihan yang sudah selesai dan formulir pengisian jumlahnya.
 */
final class ResultController extends Controller
{
    private const FILLED_TAB = 'sudah';

    public function index(Request $request, SelectedFiscalYear $selected): View
    {
        $year = $selected->current();
        $academies = $year === null ? collect() : $year->academies()->get();
        $search = mb_substr(trim($request->string('q')->toString()), 0, 200);
        $academy = $academies->first(fn (AcademyRecord $option): bool => $option->id === $request->integer('akademi'));
        $region = WorkRegion::tryFrom($request->string('wilayah')->toString());
        $filters = array_filter(['q' => $search, 'akademi' => $academy?->id, 'wilayah' => $region?->value]);
        $showFilled = $request->string('tab')->toString() === self::FILLED_TAB;
        $pattern = '%'.addcslashes($search, '%_\\').'%';

        $finished = TrainingRecord::query()
            ->havingStatus(TrainingStatus::Finished, CarbonImmutable::now())
            ->whereHas('execution', fn (Builder $query) => $query
                ->where('fiscal_year_id', $year?->id)
                ->when($region !== null, fn (Builder $execution) => $execution->where('region', $region)))
            ->when($academy !== null, fn (Builder $query) => $query->where('academy_id', $academy?->id))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $match) => $match
                ->whereHas('themeRecord', fn (Builder $theme) => $theme->whereLike('name', $pattern))
                ->orWhereHas('execution', fn (Builder $execution) => $execution->whereLike('location', $pattern))));

        // Yang perlu diisi diurutkan dari yang paling lama selesai.
        $trainings = $finished->clone()
            ->resultComplete($showFilled)
            ->with(['academy', 'execution', 'result'])
            ->orderBy('ends_on', $showFilled ? 'desc' : 'asc')
            ->orderBy('id')
            ->paginate(25)
            ->appends([...$filters, ...($showFilled ? ['tab' => self::FILLED_TAB] : [])]);

        return view('results.index', [
            'year' => $year,
            'trainings' => $trainings,
            'filters' => $filters,
            'academies' => $academies,
            'regions' => WorkRegion::cases(),
            'showFilled' => $showFilled,
            'pendingCount' => $finished->clone()->resultComplete(false)->count(),
            'filledCount' => $finished->clone()->resultComplete()->count(),
        ]);
    }

    public function edit(TrainingRecord $training): View|RedirectResponse
    {
        $training->load(['academy', 'execution', 'result', 'waves']);

        if ($training->status() !== TrainingStatus::Finished) {
            return redirect()->route('results.index')->with('warning', 'Hasil peserta diisi setelah pelatihan selesai.');
        }

        return view('results.edit', ['training' => $training, 'result' => $training->participantResult()]);
    }

    public function update(ResultRequest $request, TrainingRecord $training, RecordResult $record): RedirectResponse
    {
        $isComplete = $record->handle((int) $request->user()?->getAuthIdentifier(), $training->execution_id, $training->id, $request->toResult());

        return $isComplete
            ? redirect()->route('results.index', ['tab' => self::FILLED_TAB])->with('success', "Hasil peserta {$training->theme} disimpan.")
            : redirect()->route('results.index')->with('success', "Hasil peserta {$training->theme} disimpan. Pelatihan ini tetap di Perlu diisi sampai semua jumlahnya terisi.");
    }
}
