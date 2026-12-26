<?php

namespace App\Models;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\PlanStatus;
use App\Domain\Shared\DateRange;
use App\Domain\Shared\WorkRegion;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Persistensi pelaksanaan. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property int $fiscal_year_id
 * @property string $location
 * @property int|null $location_batch
 * @property WorkRegion|null $region
 * @property DeliveryMode $delivery_mode
 * @property CarbonImmutable|null $starts_on
 * @property CarbonImmutable|null $ends_on
 * @property PlanStatus $plan_status
 * @property string|null $return_note
 * @property string|null $training_venue
 * @property string|null $opening_venue
 * @property int|null $local_committee_count
 * @property string|null $catering_provider
 * @property string|null $lodging_provider
 * @property-read Collection<int, TrainingRecord> $trainings
 * @property-read Collection<int, FacilitationLetterRecord> $letters
 * @property-read Collection<int, EvidenceRecord> $evidences
 * @property-read Collection<int, User> $committee
 * @property-read FiscalYearRecord $fiscalYear
 */
#[Fillable([
    'fiscal_year_id', 'location', 'location_batch', 'region', 'delivery_mode', 'starts_on', 'ends_on',
    'plan_status', 'return_note', 'training_venue', 'opening_venue', 'local_committee_count', 'catering_provider',
    'lodging_provider', 'created_by', 'updated_by',
])]
class ExecutionRecord extends Model
{
    protected $table = 'executions';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'region' => WorkRegion::class,
            'delivery_mode' => DeliveryMode::class,
            'plan_status' => PlanStatus::class,
            'starts_on' => 'immutable_date:Y-m-d',
            'ends_on' => 'immutable_date:Y-m-d',
        ];
    }

    /**
     * @return BelongsTo<FiscalYearRecord, $this>
     */
    public function fiscalYear(): BelongsTo
    {
        return $this->belongsTo(FiscalYearRecord::class, 'fiscal_year_id');
    }

    /**
     * @return HasMany<TrainingRecord, $this>
     */
    public function trainings(): HasMany
    {
        return $this->hasMany(TrainingRecord::class, 'execution_id')->orderBy('id');
    }

    /**
     * @return HasMany<FacilitationLetterRecord, $this>
     */
    public function letters(): HasMany
    {
        return $this->hasMany(FacilitationLetterRecord::class, 'execution_id')->orderBy('partner_id');
    }

    /**
     * Bukti yang berlaku untuk seluruh pelaksanaan.
     *
     * @return HasMany<EvidenceRecord, $this>
     */
    public function evidences(): HasMany
    {
        return $this->hasMany(EvidenceRecord::class, 'execution_id')->whereNull('training_id')->orderBy('position')->orderBy('id');
    }

    /**
     * Pegawai panitia balai.
     *
     * @return BelongsToMany<User, $this>
     */
    public function committee(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'execution_committees', 'execution_id', 'user_id')->orderBy('name');
    }

    /**
     * Periodenya beririsan dan masih memiliki pelatihan yang tidak dibatalkan.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function scheduledWithin(Builder $query, DateRange $period): void
    {
        $query->where('starts_on', '<=', $period->end->format('Y-m-d'))
            ->where('ends_on', '>=', $period->start->format('Y-m-d'))
            ->whereHas('trainings', fn (Builder $trainings) => $trainings->whereNull('cancelled_at'));
    }

    /**
     * Nama mitra penerima SPF; kosong bila belum dipilih. Memerlukan relasi letters.partner.
     */
    public function partnerNames(): string
    {
        return $this->letters->map(fn (FacilitationLetterRecord $letter): string => $letter->partner->name)->implode(', ');
    }

    public function period(): ?DateRange
    {
        return $this->starts_on === null || $this->ends_on === null ? null : new DateRange($this->starts_on, $this->ends_on);
    }
}
