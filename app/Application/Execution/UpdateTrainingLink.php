<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\TrainingLink;

/**
 * Mengisi tautan silabus atau daftar peserta. Seperti SPF, boleh pada semua status rencana.
 */
final readonly class UpdateTrainingLink
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ExecutionRepository $executions,
        private ExecutionAudit $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidExecution
     */
    public function handle(int $actorId, int $executionId, int $trainingId, TrainingLink $link, ?string $url): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId, $trainingId, $link, $url): void {
            $current = $this->executions->find($executionId) ?? throw new InvalidExecution('Pelaksanaan tidak ditemukan.', 'url');
            $execution = $current->withTrainingLink($trainingId, $link, $url);

            if ($execution->hasSameContentAs($current)) {
                return;
            }

            $this->executions->update($execution, $actorId);
            $this->audit->recordTraining(
                AuditEventType::TrainingLinkUpdated, $current->training($trainingId)->theme, $trainingId, $executionId, $actorId,
                "diperbarui tautan {$link->label()}nya",
            );
        });
    }
}
