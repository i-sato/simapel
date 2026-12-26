<?php

namespace App\View;

use App\Domain\Performance\IndicatorUnit;

/**
 * Angka untuk tampilan dalam format Indonesia. Data kosong tidak pernah ditulis 0.
 */
final class NumberText
{
    public static function count(?int $number): string
    {
        return $number === null ? 'Belum diisi' : number_format($number, 0, ',', '.');
    }

    /**
     * Mis. "87,5%" atau "100%".
     */
    public static function percent(?float $percentage): string
    {
        return $percentage === null ? 'Belum dapat dihitung' : self::decimal($percentage).'%';
    }

    /**
     * Target atau realisasi sesuai satuannya, mis. "200 orang" atau "85%".
     */
    public static function inUnit(?float $number, IndicatorUnit $unit): string
    {
        return match (true) {
            $number === null => 'Belum diisi',
            $unit === IndicatorUnit::Percent => self::decimal($number).'%',
            default => self::decimal($number).' orang',
        };
    }

    private static function decimal(float $number): string
    {
        return rtrim(rtrim(number_format($number, 2, ',', '.'), '0'), ',');
    }
}
