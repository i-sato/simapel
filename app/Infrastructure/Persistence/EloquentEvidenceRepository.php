<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Accountability\Contracts\EvidenceRepository;
use App\Domain\Accountability\Evidence;
use App\Models\EvidenceRecord;

final class EloquentEvidenceRepository implements EvidenceRepository
{
    public function find(int $id): ?Evidence
    {
        return EvidenceRecord::query()->lockForUpdate()->find($id)?->toDomain();
    }

    public function ofExecution(int $executionId): array
    {
        return array_values(EvidenceRecord::query()
            ->where('execution_id', $executionId)
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (EvidenceRecord $record): Evidence => $record->toDomain())
            ->all());
    }

    public function insert(Evidence $evidence, int $actorId): int
    {
        return EvidenceRecord::query()->create([...$this->attributes($evidence), 'created_by' => $actorId, 'updated_by' => $actorId])->id;
    }

    public function update(Evidence $evidence, int $actorId): void
    {
        EvidenceRecord::query()->findOrFail($evidence->id)->update([...$this->attributes($evidence), 'updated_by' => $actorId]);
    }

    public function delete(int $id): void
    {
        EvidenceRecord::query()->whereKey($id)->delete();
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(Evidence $evidence): array
    {
        return [
            'execution_id' => $evidence->executionId,
            'training_id' => $evidence->trainingId,
            'standard_evidence_id' => $evidence->standardId,
            'kind' => $evidence->kind,
            'name' => $evidence->name,
            'requirement' => $evidence->requirement,
            'position' => $evidence->position,
            'url' => $evidence->url,
            'document_date' => $evidence->documentDate,
            'waiver_reason' => $evidence->waiverReason,
        ];
    }
}
