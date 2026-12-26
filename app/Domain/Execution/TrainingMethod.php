<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Metode pelaksanaan pelatihan.
 */
enum TrainingMethod: string
{
    case SelfManaged = 'swakelola';
    case Partner = 'mitra';

    public function label(): string
    {
        return match ($this) {
            self::SelfManaged => 'Swakelola',
            self::Partner => 'Mitra',
        };
    }
}
