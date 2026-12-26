<?php

namespace App\View;

use App\Domain\Shared\DateRange;
use App\Models\FiscalYearRecord;
use App\Models\TrainingRecord;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Angka pada kalender Pilih tanggal: jumlah pelaksanaan per hari dalam satu tahun anggaran.
 */
final class ScheduleCounts
{
    /**
     * Pelaksanaan yang seluruh pelatihannya dibatalkan tidak dihitung, sama seperti pada linimasa.
     *
     * @param  Collection<int, TrainingRecord>  $trainings  Sudah disaring; memerlukan relasi execution
     * @return array<string, int> Tanggal Y-m-d => jumlah
     */
    public static function perDay(Collection $trainings, FiscalYearRecord $year): array
    {
        $periods = $trainings->whereNull('cancelled_at')
            ->unique('execution_id')
            ->map(fn (TrainingRecord $training): ?DateRange => $training->execution->period())
            ->filter();

        return self::yearOf($year)->countPerDay($periods);
    }

    public static function yearOf(FiscalYearRecord $year): DateRange
    {
        return new DateRange(new CarbonImmutable("{$year->year}-01-01"), new CarbonImmutable("{$year->year}-12-31"));
    }
}
