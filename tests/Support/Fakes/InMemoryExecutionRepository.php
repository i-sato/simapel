<?php

namespace Tests\Support\Fakes;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Domain\Execution\Execution;
use App\Domain\Execution\Training;

final class InMemoryExecutionRepository implements ExecutionRepository
{
    /** @var array<int, Execution> */
    public array $executions = [];

    private int $nextId = 1;

    private int $nextTrainingId = 101;

    public function find(int $id): ?Execution
    {
        return $this->executions[$id] ?? null;
    }

    public function insert(Execution $execution, int $actorId): int
    {
        $id = $this->nextId++;
        $this->executions[$id] = $this->stored($id, $execution);

        return $id;
    }

    public function update(Execution $execution, int $actorId): void
    {
        $this->executions[(int) $execution->id] = $this->stored((int) $execution->id, $execution);
    }

    public function delete(int $id): void
    {
        unset($this->executions[$id]);
    }

    private function stored(int $id, Execution $execution): Execution
    {
        $trainings = array_map(fn (Training $training): Training => new Training(
            $training->id ?? $this->nextTrainingId++, $training->academyId, $training->themeId, $training->theme, $training->level, $training->batch,
            $training->dates, $training->targetParticipants, $training->hours, $training->syllabusUrl, $training->terms, $training->isCancelled,
            $training->enrolment, $training->adminIds, $training->instructors,
        ), array_values($execution->trainings));

        return new Execution(
            $id, $execution->fiscalYearId, $execution->location, $execution->mode, $trainings, $execution->locationBatch,
            $execution->region, $execution->period, $execution->planStatus, $execution->returnNote,
            $execution->letters, $execution->committeeIds, $execution->logistics,
        );
    }
}
