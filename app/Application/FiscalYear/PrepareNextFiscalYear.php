<?php

declare(strict_types=1);

namespace App\Application\FiscalYear;

use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Application\Shared\Contracts\Clock;
use App\Application\Shared\Contracts\Transaction;
use App\Domain\FiscalYear\FiscalYear;

/**
 * Tugas harian: mulai 15 Desember, membuat tahun anggaran berikutnya bila belum ada (B20).
 * Aman diulang; tahun yang sudah dibuat manual dilewati.
 */
final readonly class PrepareNextFiscalYear
{
    public function __construct(
        private FiscalYearRepository $fiscalYears,
        private FiscalYearCreator $creator,
        private Transaction $transaction,
        private Clock $clock,
    ) {}

    /**
     * @return int|null Tahun yang dibuat, atau null bila tidak ada yang perlu dibuat
     */
    public function handle(): ?int
    {
        $today = $this->clock->now();

        // Sebelum 15 Desember, tugas berhenti tanpa membaca database.
        if (! FiscalYear::nextYearIsDue($today)) {
            return null;
        }

        $currentYear = (int) $today->format('Y');

        return $this->transaction->run(function () use ($currentYear): ?int {
            $current = $this->fiscalYears->findByYear($currentYear);

            if ($current === null || $this->fiscalYears->findByYear($currentYear + 1) !== null) {
                return null;
            }

            $this->creator->create($currentYear + 1, $current->onboardingThreshold, $current, null);

            return $currentYear + 1;
        });
    }
}
