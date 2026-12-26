<?php

declare(strict_types=1);

namespace App\Domain\Shared;

/**
 * Perbandingan dua angka dalam persen, dibulatkan satu desimal.
 */
final class Percentage
{
    /**
     * @return float|null Null bila salah satu angkanya belum ada atau pembaginya 0
     */
    public static function of(int|float|null $part, int|float|null $whole): ?float
    {
        return $part === null || $whole === null || $whole <= 0 ? null : round($part / $whole * 100, 1);
    }
}
