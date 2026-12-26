<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Daftar id tanpa kembaran dan terurut, agar urutan memilih tidak dianggap perubahan.
 */
final class IdList
{
    /**
     * @param  array<int, int>  $ids
     * @return list<int>
     */
    public static function from(array $ids): array
    {
        $ids = array_values(array_unique($ids));
        sort($ids);

        return $ids;
    }
}
