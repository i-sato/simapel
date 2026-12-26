<?php

namespace Tests\Support\Fakes;

use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Domain\FiscalYear\FiscalYear;
use App\Domain\FiscalYear\FiscalYearStatus;

final class InMemoryFiscalYearRepository implements FiscalYearRepository
{
    /** @var array<int, FiscalYear> */
    public array $fiscalYears = [];

    public int $reads = 0;

    public function find(int $id): ?FiscalYear
    {
        $this->reads++;

        return $this->fiscalYears[$id] ?? null;
    }

    public function findByYear(int $year): ?FiscalYear
    {
        $this->reads++;

        foreach ($this->fiscalYears as $fiscalYear) {
            if ($fiscalYear->year === $year) {
                return $fiscalYear;
            }
        }

        return null;
    }

    public function insert(FiscalYear $fiscalYear, ?int $actorId): int
    {
        $id = count($this->fiscalYears) + 1;
        $this->fiscalYears[$id] = new FiscalYear(
            $id,
            $fiscalYear->year,
            $fiscalYear->onboardingThreshold,
            $fiscalYear->status,
            $fiscalYear->createdAutomatically,
            $fiscalYear->academiesCopiedFrom,
        );

        return $id;
    }

    public function update(FiscalYear $fiscalYear, int $actorId): void
    {
        $this->fiscalYears[(int) $fiscalYear->id] = $fiscalYear;
    }

    public function seed(int $year, bool $active = true, int $threshold = 90): int
    {
        return $this->insert(new FiscalYear(null, $year, $threshold, $active ? FiscalYearStatus::Active : FiscalYearStatus::Preparation), null);
    }
}
