<?php

declare(strict_types=1);

namespace App\Application\FiscalYear\Contracts;

use App\Domain\FiscalYear\Academy;

interface AcademyRepository
{
    public function find(int $id): ?Academy;

    /**
     * @return list<Academy>
     */
    public function ofFiscalYear(int $fiscalYearId): array;

    /**
     * @param  int|null  $actorId  Null bila disalin tugas terjadwal
     */
    public function insert(Academy $academy, ?int $actorId): int;

    public function update(Academy $academy, int $actorId): void;

    public function delete(int $id): void;

    /**
     * Jumlah pelatihan dan indikator PK yang memakai akademi ini.
     */
    public function usageCount(int $id): int;
}
