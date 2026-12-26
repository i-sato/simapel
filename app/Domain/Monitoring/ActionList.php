<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\EvidenceStatus;
use App\Domain\Accountability\ParticipantLetters;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\PlanStatus;
use DateTimeImmutable;

/**
 * Menyusun daftar Perlu tindakan dari keadaan data hari ini (B36, B38, B40 sampai B42).
 */
final readonly class ActionList
{
    /**
     * @param  list<Action>  $actions  Terurut menurut kepentingan pada dasbor
     */
    private function __construct(public array $actions) {}

    /**
     * @param  iterable<MonitoredExecution>  $executions
     */
    public static function of(iterable $executions, DateTimeImmutable $today): self
    {
        $today = $today->setTime(0, 0);
        $actions = [];

        foreach ($executions as $execution) {
            array_push($actions, ...self::forExecution($execution, $today));

            foreach ($execution->activeTrainings() as $training) {
                array_push($actions, ...self::forTraining($execution->id, $training, $today));
            }
        }

        usort($actions, fn (Action $one, Action $other): int => $one->rank() <=> $other->rank());

        return new self($actions);
    }

    public function count(): int
    {
        return count($this->actions);
    }

    /**
     * @return list<Action>
     */
    public function top(int $limit): array
    {
        return array_slice($this->actions, 0, $limit);
    }

    /**
     * @return list<Action>
     */
    public function in(ActionGroup $group): array
    {
        return array_values(array_filter($this->actions, fn (Action $action): bool => $action->kind->group() === $group));
    }

    /**
     * @return list<Action>
     */
    private static function forExecution(MonitoredExecution $execution, DateTimeImmutable $today): array
    {
        $actions = [];
        $start = $execution->firstTrainingDay();
        $trainings = $execution->activeTrainings();

        if ($execution->planStatus === PlanStatus::Submitted || $execution->planStatus === PlanStatus::Returned) {
            $kind = $execution->planStatus === PlanStatus::Submitted ? ActionKind::ReviewPlan : ActionKind::RevisePlan;
            $actions[] = new Action($kind, $execution->id, startsOn: $execution->period?->start);
        }

        if ($trainings === []) {
            return $actions;
        }

        $unsent = array_filter($execution->letters, fn (LetterStatus $status): bool => $status !== LetterStatus::Sent);

        if ($execution->planStatus === PlanStatus::Approved && $unsent !== []) {
            $actions[] = new Action(ActionKind::SendFacilitationLetter, $execution->id, subjectId: array_key_first($unsent), startsOn: $start);
        }

        $isReportDue = array_all($trainings, fn (MonitoredTraining $training): bool => $training->isFinished($today) && $training->hasCompleteResult);

        return [...$actions, ...self::forEvidences($execution->evidences, $execution->id, null, $start, $isReportDue, $today)];
    }

    /**
     * @return list<Action>
     */
    private static function forTraining(int $executionId, MonitoredTraining $training, DateTimeImmutable $today): array
    {
        $actions = [];
        $start = $training->dates?->start;
        $urgency = $start === null ? null : Urgency::on($today, $start);
        $isFinished = $training->isFinished($today);
        $letters = ParticipantLetters::steps(self::required($training->evidences));
        $missing = array_values(array_filter($letters, self::isMissing(...)));

        if ($urgency !== null && $missing !== []) {
            $actions[] = new Action(
                ActionKind::CompleteParticipantLetters, $executionId, $training->id, $urgency, array_column($missing, 'name'), $missing[0]->id, $start,
                $training->registrationClosesOn($today),
            );
        }

        if ($urgency !== null && $training->syllabusUrl === null) {
            $actions[] = new Action(ActionKind::FillSyllabus, $executionId, $training->id, $urgency, ['Silabus'], startsOn: $start);
        }

        if ($isFinished && ! $training->hasCompleteResult) {
            $actions[] = new Action(ActionKind::RecordResult, $executionId, $training->id, startsOn: $start);
        }

        $others = array_filter($training->evidences, fn (Evidence $evidence): bool => ! in_array($evidence, $letters, true));

        return [...$actions, ...self::forEvidences($others, $executionId, $training->id, $start, $isFinished && $training->hasCompleteResult, $today)];
    }

    /**
     * ST Panitia diingatkan sejak H-3, bukti lain sejak pelatihan dimulai, dan bukti yang wajib
     * setelah selesai baru diminta setelah hasil peserta diisi.
     *
     * @param  array<int, Evidence>  $evidences
     * @return list<Action>
     */
    private static function forEvidences(array $evidences, int $executionId, ?int $trainingId, ?DateTimeImmutable $start, bool $isReportDue, DateTimeImmutable $today): array
    {
        $actions = [];

        foreach (array_filter($evidences, self::isMissing(...)) as $evidence) {
            $isCommitteeLetter = $evidence->trainingId === null && $evidence->kind === EvidenceKind::Assignment;
            $urgency = $isCommitteeLetter && $start !== null ? Urgency::on($today, $start) : null;
            $isDue = match ($evidence->requirement) {
                EvidenceRequirement::Required => $isCommitteeLetter ? $urgency !== null : $start !== null && $start <= $today,
                EvidenceRequirement::RequiredAfterFinish => $isReportDue,
                EvidenceRequirement::Optional => false,
            };

            if ($isDue) {
                $kind = $evidence->kind === EvidenceKind::Report && $evidence->isStandard() ? ActionKind::FillReport : ActionKind::CompleteEvidence;
                $actions[] = new Action($kind, $executionId, $trainingId, $urgency, [$evidence->name], $evidence->id, $start);
            }
        }

        return $actions;
    }

    /**
     * @param  array<int, Evidence>  $evidences
     * @return array<int, Evidence>
     */
    private static function required(array $evidences): array
    {
        return array_filter($evidences, fn (Evidence $evidence): bool => $evidence->requirement === EvidenceRequirement::Required);
    }

    private static function isMissing(Evidence $evidence): bool
    {
        return $evidence->status() === EvidenceStatus::Missing;
    }
}
