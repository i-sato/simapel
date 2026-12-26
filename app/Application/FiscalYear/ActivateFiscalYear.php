<?php

declare(strict_types=1);

namespace App\Application\FiscalYear;

use App\Application\Audit\Contracts\AuditTrail;
use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\InvalidFiscalYear;

/**
 * Super Admin mengaktifkan tahun anggaran yang masih Persiapan.
 */
final readonly class ActivateFiscalYear
{
    public function __construct(
        private SuperAdminGuard $guard,
        private FiscalYearRepository $fiscalYears,
        private AuditTrail $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidFiscalYear
     */
    public function handle(int $actorId, int $fiscalYearId): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $fiscalYearId): void {
            $current = $this->fiscalYears->find($fiscalYearId) ?? throw new InvalidFiscalYear('Tahun anggaran tidak ditemukan.', 'year');

            if ($current->isActive()) {
                return;
            }

            $this->fiscalYears->update($current->activate(), $actorId);
            $this->audit->record(new AuditEvent(
                type: AuditEventType::FiscalYearActivated,
                description: $current->label().' diaktifkan.',
                actorId: $actorId,
                subjectType: 'fiscal_year',
                subjectId: $fiscalYearId,
            ));
        });
    }
}
