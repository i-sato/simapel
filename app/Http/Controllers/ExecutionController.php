<?php

namespace App\Http\Controllers;

use App\Application\Execution\SaveExecution;
use App\Domain\Execution\Execution;
use App\Http\Requests\ExecutionRequest;
use App\Http\Support\EmployeeOptions;
use App\Http\Support\OverlappingExecutions;
use App\Http\Support\SelectedFiscalYear;
use App\Models\ExecutionRecord;
use App\Models\PartnerRecord;
use App\Models\TrainingRecord;
use App\View\ScheduleNotices;
use App\View\TrainingFormRow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ExecutionController extends Controller
{
    public function __construct(private readonly SelectedFiscalYear $selected) {}

    public function show(Request $request, ExecutionRecord $execution): View
    {
        $execution->load([
            'fiscalYear', 'trainings.academy', 'trainings.waves', 'trainings.regionTargets', 'trainings.instructors', 'trainings.admins',
            'letters.partner', 'letters.creator', 'committee',
        ]);
        $editedLetter = $request->user()?->can('manage-organization') ? $execution->letters->find($request->integer('spf')) : null;

        return view('executions.show', [
            'execution' => $execution,
            'notices' => ScheduleNotices::for($execution),
            'returning' => $request->boolean('kembalikan'),
            'editedLetter' => $editedLetter,
            'employees' => $editedLetter === null ? collect() : EmployeeOptions::including([$editedLetter->creator_id]),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form($request, null);
    }

    public function store(ExecutionRequest $request, SaveExecution $save): RedirectResponse
    {
        $actorId = (int) $request->user()?->getAuthIdentifier();
        $target = $request->joinTarget();

        if ($target !== null) {
            $save->join($actorId, $target, $request->trainings());

            return redirect()->route('executions.show', $target)->with('success', 'Pelatihan ditambahkan ke pelaksanaan ini.');
        }

        $id = $save->create($actorId, $request->toInput(), $request->wantsSubmission(), $request->wantsSeparate());

        return redirect()->route('executions.show', $id)->with('success', $this->message($request));
    }

    public function edit(Request $request, ExecutionRecord $execution): View|RedirectResponse
    {
        if (! Execution::canEdit($execution->plan_status)) {
            return redirect()->route('executions.show', $execution)->with('warning', 'Rencana sedang diajukan. Tetapkan atau kembalikan dulu sebelum mengubahnya.');
        }

        return $this->form($request, $execution->load(['trainings.waves', 'trainings.regionTargets', 'trainings.instructors', 'trainings.admins', 'letters', 'committee']));
    }

    public function update(ExecutionRequest $request, ExecutionRecord $execution, SaveExecution $save): RedirectResponse
    {
        $save->update((int) $request->user()?->getAuthIdentifier(), $execution->id, $request->toInput(), $request->wantsSubmission());

        return redirect()->route('executions.show', $execution)->with('success', $this->message($request));
    }

    private function message(ExecutionRequest $request): string
    {
        return $request->wantsSubmission() ? 'Rencana diajukan.' : 'Pelaksanaan disimpan.';
    }

    private function form(Request $request, ?ExecutionRecord $execution): View
    {
        $old = $request->session()->getOldInput();
        $text = fn (string $key, ?string $saved): string => array_key_exists($key, $old)
            ? (is_scalar($old[$key]) ? (string) $old[$key] : '')
            : (string) $saved;

        $values = [
            'location' => $text('location', $execution?->location),
            'location_batch' => $text('location_batch', (string) $execution?->location_batch),
            'region' => $text('region', $execution?->region?->value),
            'delivery_mode' => $text('delivery_mode', $execution?->delivery_mode->value),
            'period_start' => $text('period_start', $execution?->starts_on?->format('Y-m-d')),
            'period_end' => $text('period_end', $execution?->ends_on?->format('Y-m-d')),
            'placement' => $text('placement', null),
            'training_venue' => $text('training_venue', $execution?->training_venue),
            'opening_venue' => $text('opening_venue', $execution?->opening_venue),
            'local_committee_count' => $text('local_committee_count', (string) $execution?->local_committee_count),
            'catering_provider' => $text('catering_provider', $execution?->catering_provider),
            'lodging_provider' => $text('lodging_provider', $execution?->lodging_provider),
        ];
        $picked = fn (string $key, array $saved): array => array_map(strval(...), $old === [] ? $saved : array_filter((array) ($old[$key] ?? []), is_scalar(...)));
        $assigned = $execution === null ? [] : [
            ...$execution->committee->modelKeys(),
            ...$execution->trainings->flatMap(fn (TrainingRecord $training): array => $training->admins->modelKeys())->all(),
        ];

        $rows = is_array($old['trainings'] ?? null)
            ? array_map(TrainingFormRow::fromInput(...), array_filter($old['trainings'], is_int(...), ARRAY_FILTER_USE_KEY))
            : $execution?->trainings->map(fn (TrainingRecord $training): array => TrainingFormRow::fromRecord($training))->all();

        return view('executions.form', [
            'execution' => $execution,
            'values' => $values,
            'rows' => $rows ?: [TrainingFormRow::blank()],
            'years' => $this->selected->all()->load('academies'),
            'partners' => PartnerRecord::query()->orderBy('name')->pluck('name', 'id'),
            'partnerIds' => $picked('partner_ids', $execution?->letters->pluck('partner_id')->all() ?? []),
            'employees' => EmployeeOptions::including($assigned),
            'committeeIds' => $picked('committee_ids', $execution?->committee->modelKeys() ?? []),
            'overlaps' => OverlappingExecutions::find($values['location'], $values['period_start'], $values['period_end'], $execution?->id),
        ]);
    }
}
