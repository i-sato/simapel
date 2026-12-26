<?php

declare(strict_types=1);

namespace App\Domain\Performance;

enum IndicatorUnit: string
{
    case People = 'orang';
    case Percent = 'persen';

    public function label(): string
    {
        return match ($this) {
            self::People => 'Jumlah (orang)',
            self::Percent => 'Persentase (persen)',
        };
    }
}
