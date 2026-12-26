<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Accountability\Contracts\StandardEvidenceRepository;
use App\Domain\Accountability\StandardEvidence;
use App\Models\StandardEvidenceRecord;

final class EloquentStandardEvidenceRepository implements StandardEvidenceRepository
{
    public function find(int $id): ?StandardEvidence
    {
        $record = StandardEvidenceRecord::query()->lockForUpdate()->find($id);

        return $record === null ? null : $this->toDomain($record);
    }

    public function all(): array
    {
        return array_values(StandardEvidenceRecord::query()->orderBy('position')->orderBy('id')->get()->map($this->toDomain(...))->all());
    }

    public function insert(StandardEvidence $evidence, int $actorId): int
    {
        return StandardEvidenceRecord::query()->create([...$this->attributes($evidence), 'created_by' => $actorId, 'updated_by' => $actorId])->id;
    }

    public function update(StandardEvidence $evidence, int $actorId): void
    {
        StandardEvidenceRecord::query()->findOrFail($evidence->id)->update([...$this->attributes($evidence), 'updated_by' => $actorId]);
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(StandardEvidence $evidence): array
    {
        return [
            'name' => $evidence->name,
            'kind' => $evidence->kind,
            'scope' => $evidence->scope,
            'onsite_requirement' => $evidence->onsite,
            'remote_requirement' => $evidence->remote,
            'position' => $evidence->position,
        ];
    }

    private function toDomain(StandardEvidenceRecord $record): StandardEvidence
    {
        return new StandardEvidence(
            $record->id, $record->name, $record->kind, $record->scope, $record->onsite_requirement, $record->remote_requirement, $record->position,
        );
    }
}
