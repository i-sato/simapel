<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Persistensi target peserta per wilayah. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property string $area
 * @property int $participants
 */
#[Fillable(['area', 'participants'])]
class RegionTargetRecord extends Model
{
    protected $table = 'region_targets';

    public $timestamps = false;
}
