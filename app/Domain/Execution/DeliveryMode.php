<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Mode penyelenggaraan pelaksanaan.
 */
enum DeliveryMode: string
{
    case Onsite = 'luring';
    case Online = 'daring';
    case SelfPaced = 'mandiri';

    public function label(): string
    {
        return match ($this) {
            self::Onsite => 'Luring',
            self::Online => 'Daring',
            self::SelfPaced => 'Mandiri',
        };
    }
}
