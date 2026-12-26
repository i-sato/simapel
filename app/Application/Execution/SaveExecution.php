<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Accountability\CopyStandardEvidence;
use App\Application\Execution\Contracts\ExecutionRepository;
use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Application\Shared\Contracts\Clock;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\OptionalPeriod;
use App\Domain\Execution\PlanStatus;
use App\Domain\FiscalYear\FiscalYear;
use App\Domain\Shared\DateRange;

/**
 * Menyusun dan mengubah pelaksanaan beserta pelatihannya. Simpan dan ajukan terjadi
 * dalam satu transaksi, sehingga rencana yang gagal diajukan tidak tersimpan sebagian.
 */
final readonly class SaveExecution
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ExecutionRepository $executions,
        private FiscalYearRepository $fiscalYears,
        private TrainingFactory $trainings,
        private AssignmentGuard $assignments,
        private CopyStandardEvidence $standardEvidence,
        private ExecutionAudit $audit,
        private Transaction $transaction,
        private Clock $clock,
    ) {}

    /**
     * @param  bool  $separate  Pengguna memilih pelaksanaan terpisah walau ada irisan di lokasi yang sama
     *
     * @throws AccessDenied|InvalidExecution
     */
    public function create(int $actorId, ExecutionInput $input, bool $submit, bool $separate = false): int
    {
        $this->guard->ensure($actorId);

        return $this->transaction->run(function () use ($actorId, $input, $submit, $separate): int {
            $period = $this->periodOf($input);
            $fiscalYear = $this->fiscalYearFor($period);

            if (! $separate && $period !== null && $this->hasOverlapAt($input->location, $period)) {
                throw new InvalidExecution('Ada pelaksanaan di lokasi dan tanggal yang beririsan. Pilih tambahkan pelatihan atau buat terpisah.', 'placement');
            }

            $this->ensureAssignable($input);
            $execution = new Execution(
                id: null,
                fiscalYearId: (int) $fiscalYear->id,
                location: $input->location,
                mode: $input->mode,
                trainings: $this->trainings->make($input->trainings, $fiscalYear),
                locationBatch: $input->locationBatch,
                region: $input->region,
                period: $period,
                letters: Execution::newLetters($input->partnerIds),
                committeeIds: $input->committeeIds,
                logistics: $input->logistics,
            );
            $execution = $submit ? $this->submitTo($fiscalYear, $execution) : $execution;

            $id = $this->executions->insert($execution, $actorId);
            $this->standardEvidence->handle($this->get($id), null, $actorId);
            $this->audit->record(AuditEventType::ExecutionCreated, $execution, $id, $actorId, 'ditambahkan');

            if ($submit) {
                $this->audit->record(AuditEventType::ExecutionPlanSubmitted, $execution, $id, $actorId, 'diajukan');
            }

            return $id;
        });
    }

    /**
     * @throws AccessDenied|InvalidExecution
     */
    public function update(int $actorId, int $executionId, ExecutionInput $input, bool $submit): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId, $input, $submit): void {
            $current = $this->get($executionId);
            $period = $this->periodOf($input);
            $fiscalYear = $this->fiscalYearFor($period);

            if ($current->planStatus === PlanStatus::Approved) {
                $this->ensureActive($fiscalYear);
            }

            $this->ensureAssignable($input, $current);
            $execution = $current->revise(
                fiscalYearId: (int) $fiscalYear->id,
                location: $input->location,
                mode: $input->mode,
                trainings: $this->trainings->make($input->trainings, $fiscalYear, $current),
                locationBatch: $input->locationBatch,
                region: $input->region,
                period: $period,
                partnerIds: $input->partnerIds,
                committeeIds: $input->committeeIds,
                logistics: $input->logistics,
            );
            $changed = ! $execution->hasSameContentAs($current);
            $execution = $submit ? $this->submitTo($fiscalYear, $execution) : $execution;

            $this->executions->update($execution, $actorId);
            $this->standardEvidence->handle($this->get($executionId), $current, $actorId);

            if ($changed) {
                $this->audit->record(AuditEventType::ExecutionUpdated, $execution, $executionId, $actorId, 'diubah');
            }

            if ($submit) {
                $this->audit->record(AuditEventType::ExecutionPlanSubmitted, $execution, $executionId, $actorId, 'diajukan');
            }
        });
    }

    /**
     * Menambahkan pelatihan ke pelaksanaan yang sudah ada.
     *
     * @param  array<int, TrainingInput>  $trainings
     *
     * @throws AccessDenied|InvalidExecution
     */
    public function join(int $actorId, int $executionId, array $trainings): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId, $trainings): void {
            $current = $this->get($executionId);
            $fiscalYear = $this->fiscalYears->find($current->fiscalYearId)
                ?? throw new InvalidExecution('Tahun anggaran tidak ditemukan.', 'placement');
            $execution = $current->addTrainings($this->trainings->make($trainings, $fiscalYear));

            $this->executions->update($execution, $actorId);
            $this->standardEvidence->handle($this->get($executionId), $current, $actorId);
            $this->audit->record(AuditEventType::ExecutionUpdated, $execution, $executionId, $actorId, 'ditambah pelatihannya');
        });
    }

    /**
     * Mengajukan rencana yang sudah tersimpan.
     *
     * @throws AccessDenied|InvalidExecution
     */
    public function submit(int $actorId, int $executionId): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $executionId): void {
            $current = $this->get($executionId);
            $fiscalYear = $this->fiscalYears->find($current->fiscalYearId)
                ?? throw new InvalidExecution('Tahun anggaran tidak ditemukan.', 'plan');
            $execution = $this->submitTo($fiscalYear, $current);

            $this->executions->update($execution, $actorId);
            $this->audit->record(AuditEventType::ExecutionPlanSubmitted, $execution, $executionId, $actorId, 'diajukan');
        });
    }

    private function get(int $executionId): Execution
    {
        return $this->executions->find($executionId) ?? throw new InvalidExecution('Pelaksanaan tidak ditemukan.', 'placement');
    }

    private function ensureAssignable(ExecutionInput $input, ?Execution $current = null): void
    {
        foreach ($input->partnerIds as $partnerId) {
            $this->assignments->ensurePartner($partnerId, 'partner_ids');
        }

        foreach ($input->committeeIds as $employeeId) {
            $this->assignments->ensureEmployee($employeeId, $current === null ? [] : $current->committeeIds, 'committee_ids');
        }
    }

    private function periodOf(ExecutionInput $input): ?DateRange
    {
        return OptionalPeriod::from($input->periodStart, $input->periodEnd, 'period_start', 'period_end');
    }

    /**
     * Mengikuti tanggal mulai; selama kosong, tahun anggaran berjalan (B21).
     */
    private function fiscalYearFor(?DateRange $period): FiscalYear
    {
        $year = (int) ($period === null ? $this->clock->now() : $period->start)->format('Y');

        return $this->fiscalYears->findByYear($year)
            ?? throw new InvalidExecution(FiscalYear::labelFor($year).' belum ada. Tambahkan dulu di Tahun anggaran dan akademi.', 'period_start');
    }

    private function hasOverlapAt(string $location, DateRange $period): bool
    {
        return array_any($this->executions->overlapping($period), fn (Execution $other): bool => $other->isAt($location));
    }

    private function submitTo(FiscalYear $fiscalYear, Execution $execution): Execution
    {
        $this->ensureActive($fiscalYear);

        return $execution->submit();
    }

    private function ensureActive(FiscalYear $fiscalYear): void
    {
        if (! $fiscalYear->isActive()) {
            throw new InvalidExecution(sprintf('%1$s masih dalam persiapan. Rencana dapat disimpan sebagai draf dan diajukan setelah %1$s aktif.', $fiscalYear->label()), 'period_start');
        }
    }
}
