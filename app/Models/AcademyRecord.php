<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Persistensi akademi per tahun anggaran. Aturan ada di App\Domain\FiscalYear.
 *
 * @property int $id
 * @property int $fiscal_year_id
 * @property string $code
 * @property string|null $name
 * @property string|null $onboarding_criterion
 * @property bool $is_active
 */
#[Fillable(['fiscal_year_id', 'code', 'name', 'onboarding_criterion', 'is_active', 'created_by', 'updated_by'])]
class AcademyRecord extends Model
{
    protected $table = 'academies';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    /**
     * @return HasMany<TrainingRecord, $this>
     */
    public function trainings(): HasMany
    {
        return $this->hasMany(TrainingRecord::class, 'academy_id');
    }

    /**
     * @return HasMany<PerformanceIndicatorRecord, $this>
     */
    public function indicators(): HasMany
    {
        return $this->hasMany(PerformanceIndicatorRecord::class, 'academy_id');
    }
}
