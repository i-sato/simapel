<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

/**
 * Lebar rentang linimasa. Keduanya terdiri atas tujuh kolom.
 */
enum TimelineScale: string
{
    case Week = 'minggu';
    case Month = 'bulan';

    public function label(): string
    {
        return match ($this) {
            self::Week => 'Minggu',
            self::Month => 'Bulan',
        };
    }

    public function daysPerColumn(): int
    {
        return $this === self::Week ? 1 : 7;
    }
}
