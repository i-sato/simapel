<?php

declare(strict_types=1);

namespace App\Domain\FiscalYear;

enum FiscalYearStatus: string
{
    case Preparation = 'persiapan';
    case Active = 'aktif';

    public function label(): string
    {
        return match ($this) {
            self::Preparation => 'Persiapan',
            self::Active => 'Aktif',
        };
    }
}
