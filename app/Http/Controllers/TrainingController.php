<?php

namespace App\Http\Controllers;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Shared\WorkRegion;
use App\Http\Support\SelectedFiscalYear;
use App\Models\AcademyRecord;
use App\Models\TrainingRecord;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class TrainingController extends Controller
{
    public function index(Request $request, SelectedFiscalYear $selected): View
    {
        $year = $selected->current();
        $academies = $year === null ? collect() : $year->academies()->get();
        $search = mb_substr(trim($request->string('q')->toString()), 0, 200);
        $academy = $academies->first(fn (AcademyRecord $option): bool => $option->id === $request->integer('akademi'));
        $region = WorkRegion::tryFrom($request->string('wilayah')->toString());
        $mode = DeliveryMode::tryFrom($request->string('mode')->toString());
        $status = TrainingStatus::tryFrom($request->string('status')->toString());
        $filters = array_filter(['q' => $search, 'akademi' => $academy?->id, 'wilayah' => $region?->value, 'mode' => $mode?->value, 'status' => $status?->value]);

        $trainings = TrainingRecord::query()
            ->with(['academy', 'execution.letters.partner', 'execution.evidences', 'evidences', 'waves'])
            ->whereHas('execution', fn (Builder $query) => $query
                ->where('fiscal_year_id', $year?->id)
                ->when($region !== null, fn (Builder $execution) => $execution->where('region', $region))
                ->when($mode !== null, fn (Builder $execution) => $execution->where('delivery_mode', $mode)))
            ->when($academy !== null, fn (Builder $query) => $query->where('academy_id', $academy?->id))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $match) => $match
                ->whereHas('themeRecord', fn (Builder $theme) => $theme->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))
                ->orWhereHas('execution', fn (Builder $execution) => $execution->whereLike('location', '%'.addcslashes($search, '%_\\').'%'))
                ->orWhereHas('execution.letters.partner', fn (Builder $partner) => $partner->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))))
            ->when($status !== null, fn ($query) => $query->havingStatus($status ?? TrainingStatus::Upcoming, CarbonImmutable::now()))
            ->orderByRaw('starts_on is null desc')
            ->orderByDesc('starts_on')
            ->orderByDesc('id')
            ->paginate(25)
            ->appends($filters);

        return view('trainings.index', [
            'year' => $year,
            'trainings' => $trainings,
            'filters' => $filters,
            'academies' => $academies,
            'regions' => WorkRegion::cases(),
            'modes' => DeliveryMode::cases(),
            'statuses' => TrainingStatus::cases(),
        ]);
    }
}
