<?php

namespace App\Models;

use App\Domain\Shared\DateRange;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Persistensi gelombang pendaftaran. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property CarbonImmutable $opens_on
 * @property CarbonImmutable $closes_on
 * @property string|null $url
 */
#[Fillable(['opens_on', 'closes_on', 'url'])]
class RegistrationWaveRecord extends Model
{
    protected $table = 'registration_waves';

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['opens_on' => 'immutable_date:Y-m-d', 'closes_on' => 'immutable_date:Y-m-d'];
    }

    public function period(): DateRange
    {
        return new DateRange($this->opens_on, $this->closes_on);
    }
}
