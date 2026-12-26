<?php

namespace App\Http\Support;

use App\Domain\Monitoring\TimelineScale;
use App\Domain\Monitoring\TimelineWindow;
use App\Models\FiscalYearRecord;
use Carbon\CarbonImmutable;

/**
 * Rentang linimasa yang diminta lewat alamat halaman.
 */
final class TimelineChoice
{
    /**
     * Tanpa tanggal yang sah, acuannya hari ini, atau hari terdekat di dalam tahun anggaran yang dipilih.
     */
    public static function window(FiscalYearRecord $year, ?TimelineScale $scale, ?string $date, TimelineScale $default): TimelineWindow
    {
        $anchor = CarbonImmutable::hasFormat((string) $date, 'Y-m-d') ? new CarbonImmutable((string) $date) : self::today($year);

        return new TimelineWindow($scale ?? $default, $anchor);
    }

    /**
     * Rentang dasbor ditulis sebagai satu nilai, mis. "minggu_2026-05-04".
     */
    public static function fromKey(FiscalYearRecord $year, string $key): TimelineWindow
    {
        [$scale, $date] = [...explode('_', $key, 2), ''];

        return self::window($year, TimelineScale::tryFrom($scale), $date, TimelineScale::Week);
    }

    public static function key(TimelineWindow $window): string
    {
        return $window->scale->value.'_'.$window->anchor->format('Y-m-d');
    }

    private static function today(FiscalYearRecord $year): CarbonImmutable
    {
        $first = CarbonImmutable::create($year->year);

        return CarbonImmutable::today()->max($first)->min($first?->endOfYear()->startOfDay());
    }
}
