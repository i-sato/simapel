<?php

declare(strict_types=1);

namespace App\Application\Performance\Contracts;

use App\Domain\Performance\PerformanceIndicator;

interface IndicatorRepository
{
    public function find(int $id): ?PerformanceIndicator;

    /**
     * @return list<PerformanceIndicator>
     */
    public function ofFiscalYear(int $fiscalYearId): array;

    public function insert(PerformanceIndicator $indicator, int $actorId): int;

    public function update(PerformanceIndicator $indicator, int $actorId): void;

    public function delete(int $id): void;
}
