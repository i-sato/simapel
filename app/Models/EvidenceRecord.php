<?php

namespace App\Models;

use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Persistensi bukti pertanggungjawaban. Aturan ada di App\Domain\Accountability.
 *
 * @property int $id
 * @property int $execution_id
 * @property int|null $training_id
 * @property int|null $standard_evidence_id
 * @property EvidenceKind $kind
 * @property string $name
 * @property EvidenceRequirement $requirement
 * @property int $position
 * @property string|null $url
 * @property CarbonImmutable|null $document_date
 * @property string|null $waiver_reason
 */
#[Fillable([
    'execution_id', 'training_id', 'standard_evidence_id', 'kind', 'name', 'requirement', 'position', 'url',
    'document_date', 'waiver_reason', 'created_by', 'updated_by',
])]
class EvidenceRecord extends Model
{
    protected $table = 'accountability_items';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => EvidenceKind::class,
            'requirement' => EvidenceRequirement::class,
            'document_date' => 'immutable_date:Y-m-d',
        ];
    }

    public function toDomain(): Evidence
    {
        return new Evidence(
            id: $this->id,
            executionId: $this->execution_id,
            trainingId: $this->training_id,
            kind: $this->kind,
            name: $this->name,
            requirement: $this->requirement,
            position: $this->position,
            url: $this->url,
            documentDate: $this->document_date,
            waiverReason: $this->waiver_reason,
            standardId: $this->standard_evidence_id,
        );
    }
}
