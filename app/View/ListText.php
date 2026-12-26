<?php

namespace App\View;

use Illuminate\Support\Arr;

/**
 * Daftar nama dalam satu kalimat, mis. "Bukti penginapan dan Laporan" atau "A, B, dan C".
 */
final class ListText
{
    /**
     * @param  array<int, string>  $names
     */
    public static function join(array $names): string
    {
        return Arr::join($names, ', ', count($names) > 2 ? ', dan ' : ' dan ');
    }

    /**
     * Kata terakhir yang sama hanya ditulis sekali, mis. "BA, SK, dan ST Peserta".
     *
     * @param  array<int, string>  $names
     */
    public static function joinSharingLastWord(array $names): string
    {
        $words = array_unique(array_map(fn (string $name): string => (string) strrchr($name, ' '), $names));
        $shared = count($names) > 1 && count($words) === 1 ? (string) reset($words) : '';

        return $shared === '' ? self::join($names) : self::join(array_map(fn (string $name): string => substr($name, 0, -strlen($shared)), $names)).$shared;
    }
}
