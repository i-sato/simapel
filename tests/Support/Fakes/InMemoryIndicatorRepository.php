<?php

namespace Tests\Support\Fakes;

use App\Application\Performance\Contracts\IndicatorRepository;
use App\Domain\Performance\PerformanceIndicator;

final class InMemoryIndicatorRepository implements IndicatorRepository
{
    /** @var array<int, PerformanceIndicator> */
    public array $indicators = [];

    private int $nextId = 1;

    public function find(int $id): ?PerformanceIndicator
    {
        return $this->indicators[$id] ?? null;
    }

    public function ofFiscalYear(int $fiscalYearId): array
    {
        return array_values(array_filter($this->indicators, fn (PerformanceIndicator $indicator): bool => $indicator->fiscalYearId === $fiscalYearId));
    }

    public function insert(PerformanceIndicator $indicator, int $actorId): int
    {
        $id = $this->nextId++;
        $this->indicators[$id] = new PerformanceIndicator(
            $id, $indicator->fiscalYearId, $indicator->academyId, $indicator->name, $indicator->unit, $indicator->target, $indicator->realization, $indicator->dataDate,
        );

        return $id;
    }

    public function update(PerformanceIndicator $indicator, int $actorId): void
    {
        $this->indicators[(int) $indicator->id] = $indicator;
    }

    public function delete(int $id): void
    {
        unset($this->indicators[$id]);
    }
}
