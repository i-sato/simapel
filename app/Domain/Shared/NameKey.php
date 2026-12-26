<?php

declare(strict_types=1);

namespace App\Domain\Shared;

/**
 * Kunci pembanding nama: huruf kecil, tanpa tanda baca, spasi tunggal.
 * "PT. Maju  Jaya" = "pt maju jaya".
 */
final class NameKey
{
    public static function of(string $name): string
    {
        return trim((string) preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($name)));
    }
}
