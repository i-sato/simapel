<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Execution\FacilitationLetter;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\LetterStatus;

/**
 * Memperbarui pembuat, status, dan tautan SPF satu mitra.
 */
final readonly class UpdateFacilitationLetter
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ExecutionRepository $executions,
        private AssignmentGuard $assignments,
        private ExecutionAudit $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidExecution
     */
    public function handle(int $actorId, int $executionId, int $partnerId, LetterStatus $status, ?int $creatorId, ?string $url): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId, $partnerId, $status, $creatorId, $url): void {
            $execution = $this->executions->find($executionId) ?? throw new InvalidExecution('Pelaksanaan tidak ditemukan.', 'partner_ids');
            $current = $execution->letter($partnerId);

            if ($creatorId !== null) {
                $this->assignments->ensureEmployee($creatorId, array_filter([$current->creatorId]), 'creator_id');
            }

            $letter = new FacilitationLetter($partnerId, $status, $creatorId, $url);

            if ($letter == $current) {
                return;
            }

            $this->executions->update($execution->updateLetter($letter), $actorId);
            $this->audit->recordLetter($letter, $execution, $executionId, $actorId);
        });
    }
}
