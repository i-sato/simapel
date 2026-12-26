<?php

namespace Tests\Support\Fakes;

use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Domain\FiscalYear\Academy;

final class InMemoryAcademyRepository implements AcademyRepository
{
    /** @var array<int, Academy> */
    public array $academies = [];

    /** @var array<int, int> */
    public array $usage = [];

    private int $nextId = 1;

    public function find(int $id): ?Academy
    {
        return $this->academies[$id] ?? null;
    }

    public function ofFiscalYear(int $fiscalYearId): array
    {
        return array_values(array_filter($this->academies, fn (Academy $academy): bool => $academy->fiscalYearId === $fiscalYearId));
    }

    public function insert(Academy $academy, ?int $actorId): int
    {
        $id = $this->nextId++;
        $this->academies[$id] = new Academy($id, $academy->fiscalYearId, $academy->code, $academy->name, $academy->isActive, $academy->onboardingCriterion);

        return $id;
    }

    public function update(Academy $academy, int $actorId): void
    {
        $this->academies[(int) $academy->id] = $academy;
    }

    public function delete(int $id): void
    {
        unset($this->academies[$id]);
    }

    public function usageCount(int $id): int
    {
        return $this->usage[$id] ?? 0;
    }

    public function seed(int $fiscalYearId, string $code, bool $active = true, ?string $name = null, ?string $criterion = null): int
    {
        return $this->insert(new Academy(null, $fiscalYearId, $code, $name, $active, $criterion), null);
    }
}
