<?php

declare(strict_types=1);

namespace App\Application\Execution\Contracts;

use App\Domain\Execution\Execution;

interface ExecutionRepository
{
    public function find(int $id): ?Execution;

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
