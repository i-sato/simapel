<?php

declare(strict_types=1);

namespace App\Application\FiscalYear\Contracts;

use App\Domain\FiscalYear\FiscalYear;

interface FiscalYearRepository
{
    public function find(int $id): ?FiscalYear;

    public function findByYear(int $year): ?FiscalYear;

    /**
     * @param  int|null  $actorId  Null bila dibuat tugas terjadwal
     */
    public function insert(FiscalYear $fiscalYear, ?int $actorId): int;

    public function update(FiscalYear $fiscalYear, int $actorId): void;
}
