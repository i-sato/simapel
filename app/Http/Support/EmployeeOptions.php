<?php

namespace App\Http\Support;

use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Pilihan pegawai pada formulir: yang aktif, ditambah yang sudah bertugas walau kini nonaktif.
 */
final class EmployeeOptions
{
    /**
     * @param  array<int, int|null>  $assignedIds
     * @return Collection<int, string> Id pegawai => nama
     */
    public static function including(array $assignedIds): Collection
    {
        return User::query()
            ->where('is_active', true)
            ->orWhereIn('id', array_filter($assignedIds))
            ->orderBy('name')
            ->get(['id', 'name', 'is_active'])
            ->mapWithKeys(fn (User $user): array => [$user->id => $user->name.($user->is_active ? '' : ' (tidak aktif)')]);
    }
}
