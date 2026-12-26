<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Domain\Execution\Execution;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingTerms;
use App\Domain\Shared\DateRange;
use App\Models\ExecutionRecord;
use App\Models\TrainingRecord;

final class EloquentExecutionRepository implements ExecutionRepository
{
    public function find(int $id): ?Execution
    {
        $record = ExecutionRecord::query()->with('trainings')->lockForUpdate()->find($id);

        return $record === null ? null : $this->toDomain($record);
    }

    public function overlapping(DateRange $period): array
    {
        return array_values(ExecutionRecord::query()
            ->scheduledWithin($period)
            ->with('trainings')
            ->orderBy('starts_on')
            ->get()
            ->map($this->toDomain(...))
            ->all());
    }

    public function insert(Execution $execution, int $actorId): int
    {
        $record = ExecutionRecord::query()->create([...$this->attributes($execution), 'created_by' => $actorId, 'updated_by' => $actorId]);

        foreach ($execution->trainings as $training) {
            $record->trainings()->create($this->trainingAttributes($training));
        }

        return $record->id;
    }

    public function update(Execution $execution, int $actorId): void
    {
        $record = ExecutionRecord::query()->findOrFail($execution->id);
        $record->update([...$this->attributes($execution), 'updated_by' => $actorId]);

        $record->trainings()->whereNotIn('id', array_filter(array_column($execution->trainings, 'id')))->delete();
        $stored = $record->trainings()->get()->keyBy('id');

        foreach ($execution->trainings as $training) {
            $row = $training->id === null ? $record->trainings()->make() : $stored->get($training->id);
            $row?->fill($this->trainingAttributes($training));

            if ($training->isCancelled !== ($row?->cancelled_at !== null)) {
                $row?->fill(['cancelled_at' => $training->isCancelled ? now() : null]);
            }

            $row?->save();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(Execution $execution): array
    {
        return [
            'fiscal_year_id' => $execution->fiscalYearId,
            'location' => $execution->location,
            'location_batch' => $execution->locationBatch,
            'region' => $execution->region,
            'delivery_mode' => $execution->mode,
            'starts_on' => $execution->period?->start,
            'ends_on' => $execution->period?->end,
            'plan_status' => $execution->planStatus,
            'return_note' => $execution->returnNote,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function trainingAttributes(Training $training): array
    {
        return [
            'academy_id' => $training->academyId,
            'theme' => $training->theme,
            'level' => $training->level,
            'batch' => $training->batch,
            'starts_on' => $training->dates?->start,
            'ends_on' => $training->dates?->end,
            'target_participants' => $training->targetParticipants,
            'training_hours' => $training->hours,
            'syllabus_url' => $training->syllabusUrl,
            'method' => $training->terms->method,
            'audience' => $training->terms->audience,
            'zoning' => $training->terms->zoning,
            'selection_flow' => $training->terms->selectionFlow,
            'has_mid_test' => $training->terms->hasMidTest,
            'hours_in_syllabus' => $training->terms->hoursInSyllabus,
            'certification' => $training->terms->certification,
            'certification_body' => $training->terms->certificationBody,
            'certificate_shows_score' => $training->terms->certificateShowsScore,
        ];
    }

    private function toDomain(ExecutionRecord $record): Execution
    {
        return new Execution(
            id: $record->id,
            fiscalYearId: $record->fiscal_year_id,
            location: $record->location,
            mode: $record->delivery_mode,
            trainings: array_values($record->trainings->map($this->toTraining(...))->all()),
            locationBatch: $record->location_batch,
            region: $record->region,
            period: $record->period(),
            planStatus: $record->plan_status,
            returnNote: $record->return_note,
        );
    }

    private function toTraining(TrainingRecord $record): Training
    {
        return new Training(
            id: $record->id,
            academyId: $record->academy_id,
            theme: $record->theme,
            level: $record->level,
            batch: $record->batch,
            dates: $record->dates(),
            targetParticipants: $record->target_participants,
            hours: $record->training_hours,
            syllabusUrl: $record->syllabus_url,
            terms: new TrainingTerms(
                $record->method,
                $record->audience,
                $record->zoning,
                $record->selection_flow,
                $record->has_mid_test,
                $record->hours_in_syllabus,
                $record->certification,
                $record->certification_body,
                $record->certificate_shows_score,
            ),
            isCancelled: $record->cancelled_at !== null,
        );
    }
}
