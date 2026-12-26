<?php

declare(strict_types=1);

namespace App\Application\Accountability\Contracts;

use App\Domain\Accountability\StandardEvidence;

interface StandardEvidenceRepository
{
    public function find(int $id): ?StandardEvidence;

    /**
     * @return list<StandardEvidence> Menurut urutan tampil
     */
    public function all(): array;

    public function insert(StandardEvidence $evidence, int $actorId): int;

    public function update(StandardEvidence $evidence, int $actorId): void;
}
