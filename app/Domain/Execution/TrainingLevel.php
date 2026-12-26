<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Level pelatihan.
 */
enum TrainingLevel: string
{
    case Basic = 'dasar';
    case Intermediate = 'menengah';
    case Advanced = 'mahir';

    public function label(): string
    {
        return match ($this) {
            self::Basic => 'Dasar',
            self::Intermediate => 'Menengah',
            self::Advanced => 'Mahir',
        };
    }
}
