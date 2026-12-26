<?php

declare(strict_types=1);

namespace App\Application\Accountability\Contracts;

use App\Domain\Accountability\Evidence;

interface EvidenceRepository
{
    public function find(int $id): ?Evidence;

    /**
     * @return list<Evidence>
     */
    public function ofExecution(int $executionId): array;

    public function insert(Evidence $evidence, int $actorId): int;

    public function update(Evidence $evidence, int $actorId): void;

    public function delete(int $id): void;
}
