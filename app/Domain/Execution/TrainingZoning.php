<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Zonasi peserta pelatihan.
 */
enum TrainingZoning: string
{
    case WorkRegion = 'wilayah_kerja';
    case National = 'nasional';

    public function label(): string
    {
        return match ($this) {
            self::WorkRegion => 'Wilayah kerja',
            self::National => 'Nasional',
        };
    }
}
