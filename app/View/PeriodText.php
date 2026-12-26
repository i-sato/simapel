<?php

namespace App\View;

use App\Domain\Shared\DateRange;
use Carbon\CarbonImmutable;

/**
 * Rentang tanggal untuk tampilan, mis. "4–8 Mei 2026" atau "25 Mei–19 Juni 2026".
 */
final class PeriodText
{
    public static function of(?DateRange $period): string
    {
        if ($period === null) {
            return 'Belum diisi';
        }

        $start = CarbonImmutable::instance($period->start);
        $end = CarbonImmutable::instance($period->end);
        $format = match (true) {
            $start->isSameDay($end) => null,
            $start->isSameMonth($end) => 'j',
            $start->isSameYear($end) => 'j F',
            default => 'j F Y',
        };

        return ($format === null ? '' : $start->translatedFormat($format).'–').$end->translatedFormat('j F Y');
    }

    /**
     * Tanpa tahun untuk ruang sempit, mis. "4–7 Mei". Tahun tetap ditulis bila rentangnya melewati tahun.
     */
    public static function short(DateRange $period): string
    {
        $year = $period->end->format('Y');

        return $period->start->format('Y') === $year ? str_replace(' '.$year, '', self::of($period)) : self::of($period);
    }
}
