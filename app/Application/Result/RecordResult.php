<?php

declare(strict_types=1);

namespace App\Application\Result;

use App\Application\Audit\Contracts\AuditTrail;
use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\Result\Contracts\ResultRepository;
use App\Application\Shared\Contracts\Clock;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\Certification;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Result\InvalidResult;
use App\Domain\Result\ParticipantResult;

/**
 * Mengisi atau mengubah hasil peserta pelatihan yang sudah selesai.
 */
final readonly class RecordResult
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ExecutionRepository $executions,
        private ResultRepository $results,
        private AuditTrail $audit,
        private Transaction $transaction,
        private Clock $clock,
    ) {}

    /**
     * Jumlah sertifikasi diabaikan bila pelatihannya tanpa sertifikasi.
     *
     * @return bool True bila seluruh jumlahnya sudah terisi
     *
     * @throws AccessDenied|InvalidExecution|InvalidResult
     */
    public function handle(int $actorId, int $executionId, int $trainingId, ParticipantResult $result): bool
    {
        $this->guard->ensure($actorId);

        return $this->transaction->run(function () use ($actorId, $executionId, $trainingId, $result): bool {
            $execution = $this->executions->find($executionId) ?? throw new InvalidExecution('Pelaksanaan tidak ditemukan.');
            $training = $execution->training($trainingId);

            if (Training::statusOn($this->clock->now(), $training->dates, $training->isCancelled) !== TrainingStatus::Finished) {
                throw new InvalidResult('Hasil peserta diisi setelah pelatihan selesai.');
            }

            $hasCertification = $training->terms->certification !== Certification::None;
            $result = $hasCertification ? $result : $result->withoutCertification();
            $current = $this->results->find($trainingId);

            if ($current === null && $result->isEmpty()) {
                throw new InvalidResult('Isi sedikitnya satu jumlah peserta.', 'registered');
            }

            if ($current === null || ! $result->isSameAs($current)) {
                $this->results->save($trainingId, $result, $actorId);
                $this->record($current === null ? AuditEventType::ResultRecorded : AuditEventType::ResultUpdated, $training->theme, $trainingId, $executionId, $actorId, $result);
            }

            return $result->isComplete($hasCertification);
        });
    }

    private function record(AuditEventType $type, string $theme, int $trainingId, int $executionId, int $actorId, ParticipantResult $result): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Hasil peserta pelatihan %s %s.', $theme, $type === AuditEventType::ResultRecorded ? 'diisi' : 'diubah'),
            actorId: $actorId,
            subjectType: 'training',
            subjectId: $trainingId,
            context: [
                'execution_id' => $executionId,
                'registered' => $result->registered->total,
                'accepted' => $result->accepted->total,
                'onboarded' => $result->onboarded->total,
                'passed' => $result->passed->total,
                'certified' => $result->certified,
                'competent' => $result->competent,
            ],
        ));
    }
}
