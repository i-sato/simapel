<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Domain\Execution\Enrolment;
use App\Domain\Execution\Execution;
use App\Domain\Execution\FacilitationLetter;
use App\Domain\Execution\Instructor;
use App\Domain\Execution\Logistics;
use App\Domain\Execution\RegionTarget;
use App\Domain\Execution\RegistrationWave;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingTerms;
use App\Domain\Shared\DateRange;
use App\Models\ExecutionRecord;
use App\Models\FacilitationLetterRecord;
use App\Models\InstructorRecord;
use App\Models\RegionTargetRecord;
use App\Models\RegistrationWaveRecord;
use App\Models\TrainingRecord;

final class EloquentExecutionRepository implements ExecutionRepository
{
    private const RELATIONS = ['trainings.waves', 'trainings.regionTargets', 'trainings.instructors', 'trainings.admins', 'letters', 'committee'];

    public function find(int $id): ?Execution
    {
        $record = ExecutionRecord::query()->with(self::RELATIONS)->lockForUpdate()->find($id);

        return $record === null ? null : $this->toDomain($record);
    }

    public function overlapping(DateRange $period): array
    {
        return array_values(ExecutionRecord::query()
            ->scheduledWithin($period)
            ->with(self::RELATIONS)
            ->orderBy('starts_on')
            ->get()
            ->map($this->toDomain(...))
            ->all());
    }

    public function insert(Execution $execution, int $actorId): int
    {
        $record = ExecutionRecord::query()->create([...$this->attributes($execution), 'created_by' => $actorId, 'updated_by' => $actorId]);

        foreach ($execution->trainings as $training) {
            $this->saveTraining($record->trainings()->make(), $training);
        }

        $this->savePreparation($record, $execution);

        return $record->id;
    }

    public function update(Execution $execution, int $actorId): void
    {
        $record = ExecutionRecord::query()->findOrFail($execution->id);
        $record->update([...$this->attributes($execution), 'updated_by' => $actorId]);

        $record->trainings()->whereNotIn('id', array_filter(array_column($execution->trainings, 'id')))->delete();
        $stored = $record->trainings()->get()->keyBy('id');

        foreach ($execution->trainings as $training) {
            $this->saveTraining($training->id === null ? $record->trainings()->make() : $stored->findOrFail($training->id), $training);
        }

        $this->savePreparation($record, $execution);
    }

    public function delete(int $id): void
    {
        $record = ExecutionRecord::query()->findOrFail($id);
        $record->trainings()->delete();
        $record->delete();
    }

    private function saveTraining(TrainingRecord $row, Training $training): void
    {
        $row->fill($this->trainingAttributes($training));

        if ($training->isCancelled !== ($row->cancelled_at !== null)) {
            $row->fill(['cancelled_at' => $training->isCancelled ? now() : null]);
        }

        $isNew = ! $row->exists;
        $row->save();
        $before = $isNew ? null : $this->toTraining($row->load(['waves', 'regionTargets', 'instructors', 'admins']));
        $row->admins()->sync($training->adminIds);

        // Baris rincian ditulis ulang hanya bila isinya berubah.
        if ($before?->instructors != $training->instructors) {
            $row->instructors()->delete();
            $row->instructors()->createMany(array_map(fn (Instructor $instructor): array => [
                'name' => $instructor->name, 'institution' => $instructor->institution,
            ], $training->instructors));
        }

        if ($before?->enrolment->waves != $training->enrolment->waves) {
            $row->waves()->delete();
            $row->waves()->createMany(array_map(fn (RegistrationWave $wave): array => [
                'opens_on' => $wave->period->start, 'closes_on' => $wave->period->end, 'url' => $wave->url,
            ], $training->enrolment->waves));
        }

        if ($before?->enrolment->regionTargets != $training->enrolment->regionTargets) {
            $row->regionTargets()->delete();
            $row->regionTargets()->createMany(array_map(fn (RegionTarget $target): array => [
                'area' => $target->area, 'participants' => $target->participants,
            ], $training->enrolment->regionTargets));
        }
    }

    private function savePreparation(ExecutionRecord $record, Execution $execution): void
    {
        $record->committee()->sync($execution->committeeIds);
        $record->letters()->whereNotIn('partner_id', array_column($execution->letters, 'partnerId'))->delete();

        foreach ($execution->letters as $letter) {
            $record->letters()->updateOrCreate(['partner_id' => $letter->partnerId], [
                'status' => $letter->status, 'creator_id' => $letter->creatorId, 'url' => $letter->url,
            ]);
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
            'training_venue' => $execution->logistics->trainingVenue,
            'opening_venue' => $execution->logistics->openingVenue,
            'local_committee_count' => $execution->logistics->localCommitteeCount,
            'catering_provider' => $execution->logistics->cateringProvider,
            'lodging_provider' => $execution->logistics->lodgingProvider,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function trainingAttributes(Training $training): array
    {
        return [
            'academy_id' => $training->academyId,
            'theme_id' => $training->themeId,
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
            'registration_quota' => $training->enrolment->quota,
            'participant_list_url' => $training->enrolment->participantListUrl,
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
            letters: array_values($record->letters->map(fn (FacilitationLetterRecord $letter): FacilitationLetter => new FacilitationLetter(
                $letter->partner_id, $letter->status, $letter->creator_id, $letter->url,
            ))->all()),
            committeeIds: $record->committee->modelKeys(),
            logistics: new Logistics(
                $record->training_venue, $record->opening_venue, $record->local_committee_count, $record->catering_provider, $record->lodging_provider,
            ),
        );
    }

    private function toTraining(TrainingRecord $record): Training
    {
        return new Training(
            id: $record->id,
            academyId: $record->academy_id,
            themeId: $record->theme_id,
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
            enrolment: new Enrolment(
                quota: $record->registration_quota,
                waves: $record->waves->map(fn (RegistrationWaveRecord $wave): RegistrationWave => new RegistrationWave($wave->period(), $wave->url))->all(),
                regionTargets: array_values($record->regionTargets->map(fn (RegionTargetRecord $target): RegionTarget => new RegionTarget($target->area, $target->participants))->all()),
                participantListUrl: $record->participant_list_url,
            ),
            adminIds: $record->admins->modelKeys(),
            instructors: array_values($record->instructors->map(fn (InstructorRecord $instructor): Instructor => new Instructor($instructor->name, $instructor->institution))->all()),
        );
    }
}
