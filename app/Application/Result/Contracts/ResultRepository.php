<?php

declare(strict_types=1);

namespace App\Application\Result\Contracts;

use App\Domain\Result\ParticipantResult;

interface ResultRepository
{
    public function find(int $trainingId): ?ParticipantResult;

    /**
     * Menambah atau mengganti hasil pelatihan ini.
     */
    public function save(int $trainingId, ParticipantResult $result, int $actorId): void;
}
