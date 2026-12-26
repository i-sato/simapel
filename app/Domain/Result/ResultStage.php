<?php

declare(strict_types=1);

namespace App\Domain\Result;

/**
 * Tahapan peserta, berurutan: jumlah satu tahapan tidak melebihi tahapan sebelumnya.
 */
enum ResultStage: string
{
    case Registered = 'registered';
    case Accepted = 'accepted';
    case Onboarded = 'onboarded';
    case Passed = 'passed';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Pendaftar',
            self::Accepted => 'Diterima',
            self::Onboarded => 'Onboarding',
            self::Passed => 'Lulus',
        };
    }
}
