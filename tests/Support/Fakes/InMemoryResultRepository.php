<?php

namespace Tests\Support\Fakes;

use App\Application\Result\Contracts\ResultRepository;
use App\Domain\Result\ParticipantResult;

final class InMemoryResultRepository implements ResultRepository
{
    /** @var array<int, ParticipantResult> */
    public array $results = [];

    public function find(int $trainingId): ?ParticipantResult
    {
        return $this->results[$trainingId] ?? null;
    }

    public function save(int $trainingId, ParticipantResult $result, int $actorId): void
    {
        $this->results[$trainingId] = $result;
    }
}
