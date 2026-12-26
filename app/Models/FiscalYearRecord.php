<?php

namespace App\Models;

use App\Domain\FiscalYear\FiscalYear;
use App\Domain\FiscalYear\FiscalYearStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Persistensi tahun anggaran. Aturan ada di App\Domain\FiscalYear.
 *
 * @property int $id
 * @property int $year
 * @property int $onboarding_threshold
 * @property FiscalYearStatus $status
 * @property bool $created_automatically
 * @property int|null $academies_copied_from
 * @property Carbon $created_at
 */
#[Fillable(['year', 'onboarding_threshold', 'status', 'created_automatically', 'academies_copied_from', 'created_by', 'updated_by'])]
class FiscalYearRecord extends Model
{
    protected $table = 'fiscal_years';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => FiscalYearStatus::class, 'created_automatically' => 'boolean'];
    }

    /**
     * @return HasMany<AcademyRecord, $this>
     */
    public function academies(): HasMany
    {
        return $this->hasMany(AcademyRecord::class, 'fiscal_year_id')->orderBy('code');
    }

    public function label(): string
    {
        return FiscalYear::labelFor($this->year);
    }

    public function isActive(): bool
    {
        return $this->status === FiscalYearStatus::Active;
    }
}
