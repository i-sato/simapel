<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Domain\FiscalYear\Academy;
use App\Domain\FiscalYear\InvalidAcademy;
use App\Models\AcademyRecord;
use App\Models\PerformanceIndicatorRecord;
use App\Models\TrainingRecord;
use Illuminate\Database\UniqueConstraintViolationException;

final class EloquentAcademyRepository implements AcademyRepository
{
    public function find(int $id): ?Academy
    {
        $record = AcademyRecord::query()->lockForUpdate()->find($id);

        return $record === null ? null : $this->toDomain($record);
    }

    public function ofFiscalYear(int $fiscalYearId): array
    {
        return array_values(AcademyRecord::query()
            ->where('fiscal_year_id', $fiscalYearId)
            ->orderBy('code')
            ->get()
            ->map($this->toDomain(...))
            ->all());
    }

    public function insert(Academy $academy, ?int $actorId): int
    {
        try {
            $record = AcademyRecord::query()->create([
                'fiscal_year_id' => $academy->fiscalYearId,
                'code' => $academy->code,
                'name' => $academy->name,
                'onboarding_criterion' => $academy->onboardingCriterion,
                'is_active' => $academy->isActive,
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw $this->duplicate($academy);
        }

        return (int) $record->getKey();
    }

    public function update(Academy $academy, int $actorId): void
    {
        try {
            AcademyRecord::query()->findOrFail($academy->id)->update([
                'code' => $academy->code,
                'name' => $academy->name,
                'onboarding_criterion' => $academy->onboardingCriterion,
                'is_active' => $academy->isActive,
                'updated_by' => $actorId,
            ]);
        } catch (UniqueConstraintViolationException) {
            throw $this->duplicate($academy);
        }
    }

    public function delete(int $id): void
    {
        AcademyRecord::query()->whereKey($id)->delete();
    }

    public function usageCount(int $id): int
    {
        return TrainingRecord::query()->where('academy_id', $id)->count()
            + PerformanceIndicatorRecord::query()->where('academy_id', $id)->count();
    }

    private function toDomain(AcademyRecord $record): Academy
    {
        return new Academy($record->id, $record->fiscal_year_id, $record->code, $record->name, $record->is_active, $record->onboarding_criterion);
    }

    private function duplicate(Academy $academy): InvalidAcademy
    {
        return new InvalidAcademy(sprintf('%s sudah ada pada tahun anggaran ini.', $academy->code), 'code');
    }
}
