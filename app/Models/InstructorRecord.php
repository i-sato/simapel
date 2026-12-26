<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Persistensi pengajar satu pelatihan. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property string $name
 * @property string|null $institution
 */
#[Fillable(['name', 'institution'])]
class InstructorRecord extends Model
{
    protected $table = 'training_instructors';

    public $timestamps = false;
}
