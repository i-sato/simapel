<?php

namespace Tests\Support;

use App\Domain\Theme\Theme;
use App\Models\ThemeRecord;

/**
 * Tema di database uji, didaftarkan saat pertama kali dipakai.
 */
final class Themes
{
    public static function id(string $name): int
    {
        return ThemeRecord::query()->firstOrCreate(['normalized_name' => new Theme(null, $name)->normalizedName()], ['name' => $name])->id;
    }
}
