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
use App\Domain\FiscalYear\FiscalYear;
use App\Domain\FiscalYear\InvalidFiscalYear;

/**
 * Super Admin mengaktifkan tahun anggaran atau mengubah batas onboarding-nya.
 */
final readonly class UpdateFiscalYear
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
    public function activate(int $actorId, int $fiscalYearId): void
    {
        $this->change($actorId, $fiscalYearId, AuditEventType::FiscalYearActivated, 'diaktifkan',
            fn (FiscalYear $current): FiscalYear => $current->activate());
    }

    /**
     * @throws AccessDenied|InvalidFiscalYear
     */
    public function changeOnboardingThreshold(int $actorId, int $fiscalYearId, int $percent): void
    {
        $this->change($actorId, $fiscalYearId, AuditEventType::FiscalYearUpdated, 'diubah batas onboarding-nya',
            fn (FiscalYear $current): FiscalYear => $current->withOnboardingThreshold($percent));
    }

    /**
     * @param  callable(FiscalYear): FiscalYear  $change
     */
    private function change(int $actorId, int $fiscalYearId, AuditEventType $type, string $verb, callable $change): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $fiscalYearId, $type, $verb, $change): void {
            $current = $this->fiscalYears->find($fiscalYearId) ?? throw new InvalidFiscalYear('Tahun anggaran tidak ditemukan.', 'year');
            $updated = $change($current);

            if ($updated == $current) {
                return;
            }

            $this->fiscalYears->update($updated, $actorId);
            $this->audit->record(new AuditEvent(
                type: $type,
                description: sprintf('%s %s.', $current->label(), $verb),
                actorId: $actorId,
                subjectType: 'fiscal_year',
                subjectId: $fiscalYearId,
                context: [
                    'old_onboarding_threshold' => $current->onboardingThreshold,
                    'new_onboarding_threshold' => $updated->onboardingThreshold,
                    'status' => $updated->status->value,
                ],
            ));
        });
    }
}
