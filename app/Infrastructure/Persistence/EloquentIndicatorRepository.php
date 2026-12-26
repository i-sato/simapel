<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Performance\Contracts\IndicatorRepository;
use App\Domain\Performance\PerformanceIndicator;
use App\Models\PerformanceIndicatorRecord;

final class EloquentIndicatorRepository implements IndicatorRepository
{
    public function find(int $id): ?PerformanceIndicator
    {
        return PerformanceIndicatorRecord::query()->lockForUpdate()->find($id)?->toDomain();
    }

    public function ofFiscalYear(int $fiscalYearId): array
    {
        return array_values(PerformanceIndicatorRecord::query()
            ->where('fiscal_year_id', $fiscalYearId)
            ->orderBy('id')
            ->get()
            ->map(fn (PerformanceIndicatorRecord $record): PerformanceIndicator => $record->toDomain())
            ->all());
    }

    public function insert(PerformanceIndicator $indicator, int $actorId): int
    {
        return PerformanceIndicatorRecord::query()->create([...$this->attributes($indicator), 'created_by' => $actorId, 'updated_by' => $actorId])->id;
    }

    public function update(PerformanceIndicator $indicator, int $actorId): void
    {
        PerformanceIndicatorRecord::query()->findOrFail($indicator->id)->update([...$this->attributes($indicator), 'updated_by' => $actorId]);
    }

    public function delete(int $id): void
    {
        PerformanceIndicatorRecord::query()->whereKey($id)->delete();
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(PerformanceIndicator $indicator): array
    {
        return [
            'fiscal_year_id' => $indicator->fiscalYearId,
            'academy_id' => $indicator->academyId,
            'name' => $indicator->name,
            'unit' => $indicator->unit,
            'target' => $indicator->target,
            'realization' => $indicator->realization,
            'data_date' => $indicator->dataDate,
        ];
    }
}
