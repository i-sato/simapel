<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use DateTimeImmutable;

/**
 * Hitungan hari kerja Senin sampai Jumat. Libur nasional belum diperhitungkan (Tabel 17).
 */
final class WorkingDays
{
    private const FRIDAY = 5;

    /**
     * Hari kerja setelah hari ini sampai dengan tanggal tujuan, mis. Jumat ke Senin berarti 1.
     */
    public static function until(DateTimeImmutable $today, DateTimeImmutable $target): int
    {
        $count = 0;

        for ($day = $today->setTime(0, 0)->modify('+1 day'); $day <= $target; $day = $day->modify('+1 day')) {
            $count += (int) $day->format('N') <= self::FRIDAY ? 1 : 0;
        }

        return $count;
    }
}
