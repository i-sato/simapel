<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use App\Domain\Shared\DateRange;
use App\Domain\Shared\NameKey;

/**
 * Mengelompokkan pelaksanaan di lokasi yang sama dengan periode beririsan, hanya untuk tampilan (B76).
 */
final class OverlapGroups
{
    /**
     * Irisan berlaku berantai: bila A beririsan dengan B dan B dengan C, ketiganya satu kelompok.
     * Urutan masukan dipertahankan; pelaksanaan tanpa periode berdiri sendiri.
     *
     * @param  array<int, array{location: string, period: DateRange|null}>  $executions
     * @return list<non-empty-list<int>> Kunci masukan per kelompok
     */
    public static function of(array $executions): array
    {
        /** @var array<int, non-empty-list<int>> $groups */
        $groups = [];

        foreach ($executions as $key => $execution) {
            $joined = [];

            foreach ($groups as $index => $members) {
                if (array_any($members, fn (int $member): bool => self::overlap($executions[$member], $execution))) {
                    $joined[] = $index;
                }
            }

            $first = $joined[0] ?? $key;
            $members = [...array_merge(...array_map(fn (int $index): array => $groups[$index], $joined)), $key];

            foreach (array_slice($joined, 1) as $index) {
                unset($groups[$index]);
            }

            $groups[$first] = $members;
        }

        return array_values($groups);
    }

    /**
     * @param  array{location: string, period: DateRange|null}  $one
     * @param  array{location: string, period: DateRange|null}  $other
     */
    private static function overlap(array $one, array $other): bool
    {
        return $one['period'] !== null && $other['period'] !== null
            && $one['period']->overlaps($other['period'])
            && NameKey::of($one['location']) === NameKey::of($other['location']);
    }
}
