<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Identity\Contracts\UserAccountRepository;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Domain\Audit\AuditEventType;

/**
 * Memberikan tautan daftar peserta kepada Super Admin atau admin utama pelatihan itu,
 * dan mencatat siapa yang membukanya. Berkasnya memuat data pribadi peserta.
 */
final readonly class OpenParticipantList
{
    public function __construct(
        private UserAccountRepository $users,
        private ExecutionRepository $executions,
        private ExecutionAudit $audit,
    ) {}

    /**
     * @return string|null Null bila tautannya belum diisi
     *
     * @throws AccessDenied
     */
    public function handle(int $actorId, int $executionId, int $trainingId): ?string
    {
        $actor = $this->users->find($actorId);
        $training = $this->executions->find($executionId)?->training($trainingId);

        if ($actor === null || $training === null || ! $actor->isActive || ! ($actor->role->isSuperAdmin() || $training->isAdministeredBy($actorId))) {
            throw new AccessDenied;
        }

        $url = $training->enrolment->participantListUrl;

        if ($url !== null) {
            $this->audit->recordTraining(AuditEventType::ParticipantListOpened, $training->theme, $trainingId, $executionId, $actorId, 'dibuka daftar pesertanya');
        }

        return $url;
    }
}
