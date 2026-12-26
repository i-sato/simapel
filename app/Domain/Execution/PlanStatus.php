<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Status rencana pelaksanaan, diubah oleh pengguna.
 */
enum PlanStatus: string
{
    case Draft = 'draf';
    case Submitted = 'diajukan';
    case Approved = 'ditetapkan';
    case Returned = 'dikembalikan';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Submitted => 'Diajukan',
            self::Approved => 'Ditetapkan',
            self::Returned => 'Dikembalikan',
        };
    }
}
