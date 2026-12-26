<?php

namespace App\Models;

use App\Domain\Execution\Certification;
use App\Domain\Execution\SelectionFlow;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingAudience;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingMethod;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Execution\TrainingZoning;
use App\Domain\Shared\DateRange;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Persistensi pelatihan. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property int $execution_id
 * @property int $academy_id
 * @property string $theme
 * @property TrainingLevel $level
 * @property int|null $batch
 * @property CarbonImmutable|null $starts_on
 * @property CarbonImmutable|null $ends_on
 * @property int|null $target_participants
 * @property int|null $training_hours
 * @property string|null $syllabus_url
 * @property TrainingMethod $method
 * @property TrainingAudience $audience
 * @property TrainingZoning $zoning
 * @property SelectionFlow $selection_flow
 * @property bool $has_mid_test
 * @property bool $hours_in_syllabus
 * @property Certification $certification
 * @property string|null $certification_body
 * @property bool $certificate_shows_score
 * @property CarbonImmutable|null $cancelled_at
 * @property-read ExecutionRecord $execution
 * @property-read AcademyRecord $academy
 */
#[Fillable([
    'execution_id', 'academy_id', 'theme', 'level', 'batch', 'starts_on', 'ends_on', 'target_participants',
    'training_hours', 'syllabus_url', 'method', 'audience', 'zoning', 'selection_flow', 'has_mid_test',
    'hours_in_syllabus', 'certification', 'certification_body', 'certificate_shows_score', 'cancelled_at',
])]
class TrainingRecord extends Model
{
    protected $table = 'trainings';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => TrainingLevel::class,
            'starts_on' => 'immutable_date:Y-m-d',
            'ends_on' => 'immutable_date:Y-m-d',
            'method' => TrainingMethod::class,
            'audience' => TrainingAudience::class,
            'zoning' => TrainingZoning::class,
            'selection_flow' => SelectionFlow::class,
            'has_mid_test' => 'boolean',
            'hours_in_syllabus' => 'boolean',
            'certification' => Certification::class,
            'certificate_shows_score' => 'boolean',
            'cancelled_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<ExecutionRecord, $this>
     */
    public function execution(): BelongsTo
    {
        return $this->belongsTo(ExecutionRecord::class, 'execution_id');
    }

    /**
     * @return BelongsTo<AcademyRecord, $this>
     */
    public function academy(): BelongsTo
    {
        return $this->belongsTo(AcademyRecord::class, 'academy_id');
    }

    /**
     * Padanan SQL untuk Training::statusOn.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function havingStatus(Builder $query, TrainingStatus $status, CarbonImmutable $today): void
    {
        $day = $today->format('Y-m-d');

        match ($status) {
            TrainingStatus::Cancelled => $query->whereNotNull('cancelled_at'),
            TrainingStatus::Upcoming => $query->whereNull('cancelled_at')
                ->where(fn (Builder $dates) => $dates->whereNull('starts_on')->orWhere('starts_on', '>', $day)),
            TrainingStatus::Ongoing => $query->whereNull('cancelled_at')->where('starts_on', '<=', $day)->where('ends_on', '>=', $day),
            TrainingStatus::Finished => $query->whereNull('cancelled_at')->where('ends_on', '<', $day),
        };
    }

    public function dates(): ?DateRange
    {
        return $this->starts_on === null || $this->ends_on === null ? null : new DateRange($this->starts_on, $this->ends_on);
    }

    public function status(): TrainingStatus
    {
        return Training::statusOn(CarbonImmutable::now(), $this->dates(), $this->cancelled_at !== null);
    }

    /**
     * Nama yang dikenali pengguna, mis. "GTA · VD".
     */
    public function title(): string
    {
        return $this->academy->code.' · '.$this->theme;
    }
}
