<?php

namespace App\Models;

use App\Domain\Performance\IndicatorUnit;
use App\Domain\Performance\PerformanceIndicator;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Persistensi indikator PK. Aturan ada di App\Domain\Performance.
 *
 * @property int $id
 * @property int $fiscal_year_id
 * @property int|null $academy_id
 * @property string $name
 * @property IndicatorUnit $unit
 * @property float|null $target
 * @property float|null $realization
 * @property CarbonImmutable|null $data_date
 * @property-read AcademyRecord|null $academy
 */
#[Fillable(['fiscal_year_id', 'academy_id', 'name', 'unit', 'target', 'realization', 'data_date', 'created_by', 'updated_by'])]
class PerformanceIndicatorRecord extends Model
{
    protected $table = 'performance_indicators';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit' => IndicatorUnit::class,
            'target' => 'float',
            'realization' => 'float',
            'data_date' => 'immutable_date:Y-m-d',
        ];
    }

    /**
     * @return BelongsTo<AcademyRecord, $this>
     */
    public function academy(): BelongsTo
    {
        return $this->belongsTo(AcademyRecord::class, 'academy_id');
    }

    public function toDomain(): PerformanceIndicator
    {
        return new PerformanceIndicator(
            $this->id, $this->fiscal_year_id, $this->academy_id, $this->name, $this->unit, $this->target, $this->realization, $this->data_date,
        );
    }
}
