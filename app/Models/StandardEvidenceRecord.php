<?php

namespace App\Models;

use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\EvidenceScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Persistensi daftar bukti standar. Aturan ada di App\Domain\Accountability.
 *
 * @property int $id
 * @property string $name
 * @property EvidenceKind $kind
 * @property EvidenceScope $scope
 * @property EvidenceRequirement|null $onsite_requirement
 * @property EvidenceRequirement|null $remote_requirement
 * @property int $position
 */
#[Fillable(['name', 'kind', 'scope', 'onsite_requirement', 'remote_requirement', 'position', 'created_by', 'updated_by'])]
class StandardEvidenceRecord extends Model
{
    protected $table = 'accountability_templates';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => EvidenceKind::class,
            'scope' => EvidenceScope::class,
            'onsite_requirement' => EvidenceRequirement::class,
            'remote_requirement' => EvidenceRequirement::class,
        ];
    }
}
