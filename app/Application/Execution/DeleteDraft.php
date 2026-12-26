<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\InvalidExecution;

/**
 * Menghapus draf pelaksanaan yang salah dibuat beserta pelatihan, SPF, dan buktinya.
 */
final readonly class DeleteDraft
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ExecutionRepository $executions,
        private ExecutionAudit $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidExecution bila rencananya bukan draf
     */
    public function handle(int $actorId, int $executionId): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId): void {
            $execution = $this->executions->find($executionId) ?? throw new InvalidExecution('Pelaksanaan tidak ditemukan.', 'plan');
            $execution->ensureDeletable();

            $this->executions->delete($executionId);
            $this->audit->record(AuditEventType::ExecutionDeleted, $execution, $executionId, $actorId, 'dihapus');
        });
    }
}
