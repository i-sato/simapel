<?php

declare(strict_types=1);

namespace App\Application\FiscalYear;

use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\FiscalYear\InvalidFiscalYear;

/**
 * Super Admin menambah tahun anggaran secara manual (B37).
 */
final readonly class CreateFiscalYear
{
    public function __construct(
        private SuperAdminGuard $guard,
        private FiscalYearRepository $fiscalYears,
        private FiscalYearCreator $creator,
        private Transaction $transaction,
    ) {}

    /**
     * @param  int|null  $copyFromId  Tahun anggaran sumber akademi; null berarti tanpa menyalin
     *
     * @throws AccessDenied|InvalidFiscalYear
     */
    public function handle(int $actorId, int $year, int $onboardingThreshold, ?int $copyFromId): int
    {
        $this->guard->ensure($actorId);

        return $this->transaction->run(function () use ($actorId, $year, $onboardingThreshold, $copyFromId): int {
            $source = $copyFromId === null ? null : ($this->fiscalYears->find($copyFromId)
                ?? throw new InvalidFiscalYear('Tahun anggaran sumber tidak ditemukan.', 'copy_from'));

            return $this->creator->create($year, $onboardingThreshold, $source, $actorId);
        });
    }
}
