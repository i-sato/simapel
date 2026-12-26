<?php

namespace App\Console\Commands;

use App\Application\FiscalYear\PrepareNextFiscalYear;
use App\Domain\FiscalYear\FiscalYear;
use Illuminate\Console\Command;

/**
 * Membuat tahun anggaran berikutnya mulai 15 Desember. Dijalankan scheduler tiap hari.
 */
final class PrepareFiscalYearCommand extends Command
{
    protected $signature = 'simapel:fiscal-year:prepare';

    protected $description = 'Menyiapkan tahun anggaran berikutnya (mulai 15 Desember, dilewati bila sudah ada)';

    public function handle(PrepareNextFiscalYear $prepare): int
    {
        $year = $prepare->handle();

        $this->components->info($year === null
            ? 'Tidak ada tahun anggaran yang perlu disiapkan.'
            : FiscalYear::labelFor($year).' dibuat dengan status Persiapan.');

        return self::SUCCESS;
    }
}
