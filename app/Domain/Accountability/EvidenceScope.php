<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

enum EvidenceScope: string
{
    case Execution = 'pelaksanaan';
    case Training = 'pelatihan';

    public function label(): string
    {
        return match ($this) {
            self::Execution => 'Pelaksanaan',
            self::Training => 'Pelatihan',
        };
    }
}
