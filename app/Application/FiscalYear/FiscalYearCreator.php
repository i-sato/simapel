<?php

declare(strict_types=1);

namespace App\Application\FiscalYear;

use App\Application\Audit\Contracts\AuditTrail;
use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\FiscalYear;
use App\Domain\FiscalYear\InvalidFiscalYear;

/**
 * Langkah bersama pembuatan manual dan otomatis: simpan tahun, salin akademi aktif, catat audit.
 * Dipanggil di dalam transaksi.
 */
final readonly class FiscalYearCreator
{
    public function __construct(
        private FiscalYearRepository $fiscalYears,
        private AcademyRepository $academies,
        private AuditTrail $audit,
    ) {}

    /**
     * @throws InvalidFiscalYear bila tahunnya sudah ada
     */
    public function create(int $year, int $onboardingThreshold, ?FiscalYear $copyFrom, ?int $actorId): int
    {
        if ($this->fiscalYears->findByYear($year) !== null) {
            throw new InvalidFiscalYear(FiscalYear::labelFor($year).' sudah ada.', 'year');
        }

        $fiscalYear = new FiscalYear(
            id: null,
            year: $year,
            onboardingThreshold: $onboardingThreshold,
            createdAutomatically: $actorId === null,
            academiesCopiedFrom: $copyFrom?->year,
        );
        $id = $this->fiscalYears->insert($fiscalYear, $actorId);

        foreach ($copyFrom === null ? [] : $this->academies->ofFiscalYear((int) $copyFrom->id) as $academy) {
            if ($academy->isActive) {
                $this->academies->insert($academy->copyTo($id), $actorId);
            }
        }

        $this->audit->record(new AuditEvent(
            type: AuditEventType::FiscalYearCreated,
            description: $fiscalYear->label().($actorId === null ? ' dibuat otomatis.' : ' ditambahkan.'),
            actorId: $actorId,
            subjectType: 'fiscal_year',
            subjectId: $id,
            context: ['onboarding_threshold' => $onboardingThreshold, 'academies_copied_from' => $copyFrom?->year],
        ));

        return $id;
    }
}
