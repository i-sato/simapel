<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Domain\FiscalYear\FiscalYear;
use App\Domain\FiscalYear\InvalidFiscalYear;
use App\Models\FiscalYearRecord;
use Illuminate\Database\UniqueConstraintViolationException;

final class EloquentFiscalYearRepository implements FiscalYearRepository
{
    public function find(int $id): ?FiscalYear
    {
        return $this->toDomain(FiscalYearRecord::query()->lockForUpdate()->find($id));
    }

    public function findByYear(int $year): ?FiscalYear
    {
        return $this->toDomain(FiscalYearRecord::query()->where('year', $year)->first());
    }

    public function insert(FiscalYear $fiscalYear, ?int $actorId): int
    {
        try {
            $record = FiscalYearRecord::query()->create([
                'year' => $fiscalYear->year,
                'onboarding_threshold' => $fiscalYear->onboardingThreshold,
                'status' => $fiscalYear->status,
                'created_automatically' => $fiscalYear->createdAutomatically,
                'academies_copied_from' => $fiscalYear->academiesCopiedFrom,
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw new InvalidFiscalYear($fiscalYear->label().' sudah ada.', 'year');
        }

        return (int) $record->getKey();
    }

    public function update(FiscalYear $fiscalYear, int $actorId): void
    {
        FiscalYearRecord::query()->findOrFail($fiscalYear->id)->update([
            'onboarding_threshold' => $fiscalYear->onboardingThreshold,
            'status' => $fiscalYear->status,
            'updated_by' => $actorId,
        ]);
    }

    private function toDomain(?FiscalYearRecord $record): ?FiscalYear
    {
        return $record === null ? null : new FiscalYear(
            $record->id,
            $record->year,
            $record->onboarding_threshold,
            $record->status,
            $record->created_automatically,
            $record->academies_copied_from,
        );
    }
}
