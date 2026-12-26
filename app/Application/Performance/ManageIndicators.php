<?php

declare(strict_types=1);

namespace App\Application\Performance;

use App\Application\Audit\Contracts\AuditTrail;
use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Application\Performance\Contracts\IndicatorRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Performance\InvalidIndicator;
use App\Domain\Performance\PerformanceIndicator;

/**
 * Super Admin mengelola indikator PK beserta target dan realisasinya.
 */
final readonly class ManageIndicators
{
    public function __construct(
        private SuperAdminGuard $guard,
        private IndicatorRepository $indicators,
        private AcademyRepository $academies,
        private AuditTrail $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidIndicator
     */
    public function save(int $actorId, PerformanceIndicator $indicator): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $indicator): void {
            $current = $indicator->id === null ? null : $this->get($indicator->id);
            $this->ensureAcademyIsAvailable($indicator, $current);
            $this->ensureNameIsFree($indicator);

            if ($current === null) {
                $this->record(AuditEventType::IndicatorCreated, $indicator, $this->indicators->insert($indicator, $actorId), $actorId, 'ditambahkan');
            } elseif (! $indicator->hasSameContentAs($current)) {
                $this->indicators->update($indicator, $actorId);
                $this->record(AuditEventType::IndicatorUpdated, $indicator, (int) $current->id, $actorId, 'diubah');
            }
        });
    }

    /**
     * @throws AccessDenied|InvalidIndicator
     */
    public function remove(int $actorId, int $id): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $id): void {
            $indicator = $this->get($id);
            $this->indicators->delete($id);
            $this->record(AuditEventType::IndicatorDeleted, $indicator, $id, $actorId, 'dihapus');
        });
    }

    private function get(int $id): PerformanceIndicator
    {
        return $this->indicators->find($id) ?? throw new InvalidIndicator('Indikator tidak ditemukan.', 'name');
    }

    /**
     * Akademi nonaktif hanya boleh dipertahankan, tidak dipilih baru.
     */
    private function ensureAcademyIsAvailable(PerformanceIndicator $indicator, ?PerformanceIndicator $current): void
    {
        if ($indicator->academyId === null) {
            return;
        }

        $academy = $this->academies->find($indicator->academyId);

        if ($academy?->fiscalYearId !== $indicator->fiscalYearId || (! $academy->isActive && $current?->academyId !== $indicator->academyId)) {
            throw new InvalidIndicator('Pilih akademi aktif pada tahun anggaran ini.', 'academy_id');
        }
    }

    private function ensureNameIsFree(PerformanceIndicator $indicator): void
    {
        if (array_any($this->indicators->ofFiscalYear($indicator->fiscalYearId), $indicator->isDuplicateOf(...))) {
            throw new InvalidIndicator('Indikator ini sudah ada untuk akademi yang sama.', 'name');
        }
    }

    private function record(AuditEventType $type, PerformanceIndicator $indicator, int $id, int $actorId, string $verb): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Indikator PK %s %s.', mb_strimwidth($indicator->name, 0, 150, '…'), $verb),
            actorId: $actorId,
            subjectType: 'performance_indicator',
            subjectId: $id,
            context: [
                'fiscal_year_id' => $indicator->fiscalYearId,
                'academy_id' => $indicator->academyId,
                'unit' => $indicator->unit->value,
                'target' => $indicator->target,
                'realization' => $indicator->realization,
                'data_date' => $indicator->dataDate?->format('Y-m-d'),
            ],
        ));
    }
}
