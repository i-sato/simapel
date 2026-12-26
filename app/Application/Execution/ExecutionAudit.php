<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Audit\Contracts\AuditTrail;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\Execution;

/**
 * Catatan audit pelaksanaan. Isi catatan perbaikan tidak ikut dicatat karena berupa teks bebas.
 */
final readonly class ExecutionAudit
{
    public function __construct(private AuditTrail $audit) {}

    public function record(AuditEventType $type, Execution $execution, int $executionId, int $actorId, string $verb): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Pelaksanaan %s %s.', $execution->location, $verb),
            actorId: $actorId,
            subjectType: 'execution',
            subjectId: $executionId,
            context: [
                'fiscal_year_id' => $execution->fiscalYearId,
                'plan_status' => $execution->planStatus->value,
                'period_start' => $execution->period?->start->format('Y-m-d'),
                'period_end' => $execution->period?->end->format('Y-m-d'),
                'training_count' => count($execution->trainings),
            ],
        ));
    }

    public function recordTraining(AuditEventType $type, string $theme, int $trainingId, int $executionId, int $actorId, string $verb): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Pelatihan %s %s.', $theme, $verb),
            actorId: $actorId,
            subjectType: 'training',
            subjectId: $trainingId,
            context: ['execution_id' => $executionId],
        ));
    }
}
