<?php

namespace App\Models;

use App\Domain\Result\HeadCount;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultStage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Persistensi hasil peserta, hanya berupa jumlah. Aturan ada di App\Domain\Result.
 *
 * @property int $id
 * @property int $training_id
 * @property bool $totals_only
 * @property int|null $registered_total
 * @property int|null $accepted_total
 * @property int|null $onboarded_total
 * @property int|null $passed_total
 * @property int|null $certified
 * @property int|null $competent
 */
#[Fillable([
    'training_id', 'totals_only',
    'registered_male', 'registered_female', 'registered_total',
    'accepted_male', 'accepted_female', 'accepted_total',
    'onboarded_male', 'onboarded_female', 'onboarded_total',
    'passed_male', 'passed_female', 'passed_total',
    'certified', 'competent', 'created_by', 'updated_by',
])]
class TrainingResultRecord extends Model
{
    protected $table = 'training_results';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['totals_only' => 'boolean'];
    }

    /**
     * @return BelongsTo<TrainingRecord, $this>
     */
    public function training(): BelongsTo
    {
        return $this->belongsTo(TrainingRecord::class, 'training_id');
    }

    public function toDomain(): ParticipantResult
    {
        return new ParticipantResult(
            $this->totals_only,
            $this->headCount(ResultStage::Registered),
            $this->headCount(ResultStage::Accepted),
            $this->headCount(ResultStage::Onboarded),
            $this->headCount(ResultStage::Passed),
            $this->certified,
            $this->competent,
        );
    }

    private function headCount(ResultStage $stage): HeadCount
    {
        return $this->totals_only
            ? HeadCount::totalOnly($this->getAttribute("{$stage->value}_total"), $stage)
            : HeadCount::split($this->getAttribute("{$stage->value}_male"), $this->getAttribute("{$stage->value}_female"), $stage);
    }
}
