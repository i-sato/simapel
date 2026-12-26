<?php

declare(strict_types=1);

namespace App\Application\Execution\Contracts;

use App\Domain\Execution\Execution;
use App\Domain\Shared\DateRange;

interface ExecutionRepository
{
    public function find(int $id): ?Execution;

    /**
     * Pelaksanaan yang periodenya beririsan, tanpa yang seluruh pelatihannya dibatalkan.
     *
     * @return list<Execution>
     */
    public function overlapping(DateRange $period): array;

    public function insert(Execution $execution, int $actorId): int;

    /**
     * Menyimpan pelaksanaan dan menyamakan daftar pelatihannya: tanpa id ditambahkan,
     * yang tidak lagi disebut dihapus.
     */
    public function update(Execution $execution, int $actorId): void;

    /**
     * Menghapus pelaksanaan beserta seluruh isinya.
     */
    public function delete(int $id): void;
}
