<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Result\Contracts\ResultRepository;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultStage;
use App\Models\TrainingResultRecord;

final class EloquentResultRepository implements ResultRepository
{
    public function find(int $trainingId): ?ParticipantResult
    {
        return TrainingResultRecord::query()->where('training_id', $trainingId)->lockForUpdate()->first()?->toDomain();
    }

    public function save(int $trainingId, ParticipantResult $result, int $actorId): void
    {
        $record = TrainingResultRecord::query()->firstOrNew(['training_id' => $trainingId], ['created_by' => $actorId]);
        $record->fill([
            'totals_only' => $result->totalsOnly,
            'certified' => $result->certified,
            'competent' => $result->competent,
            'updated_by' => $actorId,
        ]);

        foreach (ResultStage::cases() as $stage) {
            $count = $result->count($stage);
            $record->fill(["{$stage->value}_male" => $count->male, "{$stage->value}_female" => $count->female, "{$stage->value}_total" => $count->total]);
        }

        $record->save();
    }
}
