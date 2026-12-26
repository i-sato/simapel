<?php

declare(strict_types=1);

namespace App\Application\Accountability;

use App\Application\Accountability\Contracts\EvidenceRepository;
use App\Application\Audit\Contracts\AuditTrail;
use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\InvalidEvidence;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\InvalidExecution;

/**
 * Mengisi dan mengelola bukti pertanggungjawaban. Dapat dilakukan pada semua status rencana.
 */
final readonly class ManageEvidence
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ExecutionRepository $executions,
        private EvidenceRepository $evidences,
        private AuditTrail $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @param  int|null  $trainingId  Null bila berlaku untuk seluruh pelaksanaan
     *
     * @throws AccessDenied|InvalidEvidence|InvalidExecution
     */
    public function add(int $actorId, int $executionId, ?int $trainingId, EvidenceInput $input): int
    {
        $this->guard->ensure($actorId);

        return $this->transaction->run(function () use ($actorId, $executionId, $trainingId, $input): int {
            $execution = $this->executions->find($executionId) ?? throw new InvalidEvidence('Pelaksanaan tidak ditemukan.', 'scope');

            if ($trainingId !== null) {
                $execution->training($trainingId);
            }

            $positions = array_column($this->evidences->ofExecution($executionId), 'position');
            $evidence = new Evidence(
                id: null,
                executionId: $executionId,
                trainingId: $trainingId,
                kind: $input->kind,
                name: $input->name,
                requirement: EvidenceRequirement::forCustom($input->kind, $input->required),
                position: $positions === [] ? 1 : max($positions) + 1,
                url: $input->url,
                documentDate: $input->documentDate,
            );
            $id = $this->evidences->insert($evidence, $actorId);
            $this->record(AuditEventType::EvidenceAdded, $evidence, $id, $actorId, 'ditambahkan');

            return $id;
        });
    }

    /**
     * @throws AccessDenied|InvalidEvidence
     */
    public function describe(int $actorId, int $evidenceId, EvidenceInput $input): void
    {
        $this->change($actorId, $evidenceId, AuditEventType::EvidenceUpdated, 'diperbarui', fn (Evidence $current): Evidence => $current->describe(
            $input->name, $input->kind, $input->required, $input->url, $input->documentDate,
        ));
    }

    /**
     * @throws AccessDenied|InvalidEvidence
     */
    public function waive(int $actorId, int $evidenceId, string $reason): void
    {
        $this->change($actorId, $evidenceId, AuditEventType::EvidenceWaived, 'ditandai tidak berlaku', fn (Evidence $current): Evidence => $current->waive($reason));
    }

    /**
     * @throws AccessDenied|InvalidEvidence
     */
    public function restore(int $actorId, int $evidenceId): void
    {
        $this->change($actorId, $evidenceId, AuditEventType::EvidenceRestored, 'diberlakukan kembali', fn (Evidence $current): Evidence => $current->restore());
    }

    /**
     * @throws AccessDenied|InvalidEvidence
     */
    public function remove(int $actorId, int $evidenceId): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $evidenceId): void {
            $evidence = $this->get($evidenceId);
            $evidence->ensureRemovable();
            $this->evidences->delete($evidenceId);
            $this->record(AuditEventType::EvidenceDeleted, $evidence, $evidenceId, $actorId, 'dihapus');
        });
    }

    /**
     * @param  callable(Evidence): Evidence  $change
     */
    private function change(int $actorId, int $evidenceId, AuditEventType $type, string $verb, callable $change): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $evidenceId, $type, $verb, $change): void {
            $current = $this->get($evidenceId);
            $updated = $change($current);

            if ($updated == $current) {
                return;
            }

            $this->evidences->update($updated, $actorId);
            $this->record($type, $updated, $evidenceId, $actorId, $verb);
        });
    }

    private function get(int $evidenceId): Evidence
    {
        return $this->evidences->find($evidenceId) ?? throw new InvalidEvidence('Bukti tidak ditemukan.', 'evidence');
    }

    /**
     * Tautan dan alasan tidak ikut dicatat karena dapat memuat data pribadi.
     */
    private function record(AuditEventType $type, Evidence $evidence, int $evidenceId, int $actorId, string $verb): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Bukti %s %s.', $evidence->name, $verb),
            actorId: $actorId,
            subjectType: 'evidence',
            subjectId: $evidenceId,
            context: [
                'execution_id' => $evidence->executionId,
                'training_id' => $evidence->trainingId,
                'kind' => $evidence->kind->value,
                'evidence_status' => $evidence->status()->value,
            ],
        ));
    }
}
