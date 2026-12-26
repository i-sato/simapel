<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Status pelatihan, dihitung dari tanggal kecuali Dibatalkan.
 */
enum TrainingStatus: string
{
    case Upcoming = 'akan_datang';
    case Registration = 'pendaftaran';
    case Ongoing = 'berjalan';
    case Finished = 'selesai';
    case Cancelled = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Upcoming => 'Akan datang',
            self::Registration => 'Pendaftaran',
            self::Ongoing => 'Berjalan',
            self::Finished => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
