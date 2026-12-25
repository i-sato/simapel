<?php

declare(strict_types=1);

namespace App\Domain\Shared;

/**
 * Wilayah kerja BLSDM Komdigi Yogyakarta.
 */
enum WorkRegion: string
{
    case Diy = 'diy';
    case JawaTengah = 'jawa_tengah';
    case Bali = 'bali';

    public function label(): string
    {
        return match ($this) {
            self::Diy => 'DIY',
            self::JawaTengah => 'Jawa Tengah',
            self::Bali => 'Bali',
        };
    }
}
