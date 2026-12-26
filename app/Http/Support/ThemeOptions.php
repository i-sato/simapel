<?php

namespace App\Http\Support;

use App\Models\ThemeRecord;
use Illuminate\Support\Collection;

/**
 * Pilihan tema pada formulir: yang aktif, ditambah yang sudah dipakai walau kini nonaktif.
 */
final class ThemeOptions
{
    /**
     * @param  array<int, int>  $usedIds
     * @return Collection<int, string> Id tema => nama
     */
    public static function including(array $usedIds): Collection
    {
        return ThemeRecord::query()
            ->where('is_active', true)
            ->orWhereIn('id', $usedIds)
            ->orderBy('name')
            ->get(['id', 'name', 'is_active'])
            ->mapWithKeys(fn (ThemeRecord $theme): array => [$theme->id => $theme->name.($theme->is_active ? '' : ' (nonaktif)')]);
    }
}
