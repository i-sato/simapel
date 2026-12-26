<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use DateTimeImmutable;

/**
 * Label pengingat bukti menurut jarak ke hari pertama pelatihan (Tabel 17, B36, B41).
 */
enum Urgency: string
{
    case Priority = 'prioritas';
    case Upcoming = 'perlu_disiapkan';
    case Started = 'perlu_dilengkapi';

    private const FIRST_REMINDER = 3;

    /**
     * @return self|null Null bila pelatihan masih lebih dari tiga hari kerja lagi
     */
    public static function on(DateTimeImmutable $today, DateTimeImmutable $start): ?self
    {
        if ($start <= $today->setTime(0, 0)) {
            return self::Started;
        }

        $days = WorkingDays::until($today, $start);

        return match (true) {
            $days <= 1 => self::Priority,
            $days <= self::FIRST_REMINDER => self::Upcoming,
            default => null,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Priority => 'Prioritas',
            self::Upcoming => 'Perlu disiapkan',
            self::Started => 'Perlu dilengkapi',
        };
    }
}
