<?php

declare(strict_types=1);

namespace App\Application\Accountability;

use App\Application\Accountability\Contracts\StandardEvidenceRepository;
use App\Application\Audit\Contracts\AuditTrail;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Accountability\InvalidEvidence;
use App\Domain\Accountability\StandardEvidence;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Shared\NameKey;

/**
 * Super Admin mengatur daftar bukti standar. Perubahannya hanya berlaku untuk
 * pelaksanaan dan pelatihan yang dibuat sesudahnya.
 */
final readonly class ManageStandardEvidence
{
    public function __construct(
        private SuperAdminGuard $guard,
        private StandardEvidenceRepository $standards,
        private AuditTrail $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidEvidence
     */
    public function save(int $actorId, StandardEvidence $evidence): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $evidence): void {
            $this->ensureNameIsFree($evidence);

            if ($evidence->id === null) {
                $id = $this->standards->insert($evidence, $actorId);
                $this->record(AuditEventType::StandardEvidenceCreated, $evidence, $id, $actorId, 'ditambahkan');

                return;
            }

            $current = $this->standards->find($evidence->id) ?? throw new InvalidEvidence('Bukti standar tidak ditemukan.', 'name');

            if ($evidence->scope !== $current->scope) {
                throw new InvalidEvidence('Cakupan bukti standar tidak dapat diubah. Tambahkan bukti standar baru.', 'scope');
            }

            if ($evidence != $current) {
                $this->standards->update($evidence, $actorId);
                $this->record(AuditEventType::StandardEvidenceUpdated, $evidence, $evidence->id, $actorId, 'diubah');
            }
        });
    }

    private function ensureNameIsFree(StandardEvidence $evidence): void
    {
        foreach ($this->standards->all() as $other) {
            if ($other->id !== $evidence->id && $other->scope === $evidence->scope && NameKey::of($other->name) === NameKey::of($evidence->name)) {
                throw new InvalidEvidence(sprintf('%s sudah ada di daftar.', $other->name), 'name');
            }
        }
    }

    private function record(AuditEventType $type, StandardEvidence $evidence, int $id, int $actorId, string $verb): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Bukti standar %s %s.', $evidence->name, $verb),
            actorId: $actorId,
            subjectType: 'standard_evidence',
            subjectId: $id,
            context: [
                'kind' => $evidence->kind->value,
                'scope' => $evidence->scope->value,
                'onsite' => $evidence->onsite?->value,
                'remote' => $evidence->remote?->value,
                'position' => $evidence->position,
            ],
        ));
    }
}
