<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;

/**
 * Menetapkan atau mengembalikan rencana yang diajukan, serta membatalkan pelatihannya.
 * Selama demo, seluruhnya dilakukan Super Admin (B16).
 */
final readonly class ReviewPlan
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
    public function approve(int $actorId, int $executionId): void
    {
        $this->decide($actorId, $executionId, AuditEventType::ExecutionPlanApproved, 'ditetapkan', fn (Execution $current): Execution => $current->approve());
    }

    /**
     * @throws AccessDenied|InvalidExecution
     */
    public function returnForRevision(int $actorId, int $executionId, string $note): void
    {
        $this->decide($actorId, $executionId, AuditEventType::ExecutionPlanReturned, 'dikembalikan', fn (Execution $current): Execution => $current->returnForRevision($note));
    }

    /**
     * @throws AccessDenied|InvalidExecution
     */
    public function setTrainingCancelled(int $actorId, int $executionId, int $trainingId, bool $cancelled): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId, $trainingId, $cancelled): void {
            $current = $this->get($executionId);
            $training = $current->training($trainingId);
            $execution = $current->setTrainingCancelled($trainingId, $cancelled);

            if ($training->isCancelled === $cancelled) {
                return;
            }

            $this->executions->update($execution, $actorId);
            $this->audit->recordTraining(
                $cancelled ? AuditEventType::TrainingCancelled : AuditEventType::TrainingRestored,
                $training->theme,
                $trainingId,
                $executionId,
                $actorId,
                $cancelled ? 'dibatalkan' : 'dipulihkan',
            );
        });
    }

    /**
     * @param  callable(Execution): Execution  $decision
     */
    private function decide(int $actorId, int $executionId, AuditEventType $type, string $verb, callable $decision): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId, $type, $verb, $decision): void {
            $execution = $decision($this->get($executionId));

            $this->executions->update($execution, $actorId);
            $this->audit->record($type, $execution, $executionId, $actorId, $verb);
        });
    }

    private function get(int $executionId): Execution
    {
        return $this->executions->find($executionId) ?? throw new InvalidExecution('Pelaksanaan tidak ditemukan.', 'plan');
    }
}
