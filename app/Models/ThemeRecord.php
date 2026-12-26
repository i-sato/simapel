<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Persistensi tema pelatihan. Aturan ada di App\Domain\Theme.
 *
 * @property int $id
 * @property string $name
 * @property string $normalized_name
 * @property bool $is_active
 * @property-read int|null $trainings_count
 */
#[Fillable(['name', 'normalized_name', 'is_active', 'created_by', 'updated_by'])]
class ThemeRecord extends Model
{
    protected $table = 'themes';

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
        return $this->hasMany(TrainingRecord::class, 'theme_id');
    }
}
