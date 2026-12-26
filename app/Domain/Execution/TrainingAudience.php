<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Sasaran peserta pelatihan.
 */
enum TrainingAudience: string
{
    case General = 'umum';
    case Disability = 'disabilitas';

    public function label(): string
    {
        return match ($this) {
            self::General => 'Umum',
            self::Disability => 'Disabilitas',
        };
    }
}
