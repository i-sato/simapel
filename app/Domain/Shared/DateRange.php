<?php

declare(strict_types=1);

namespace App\Domain\Shared;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Rentang tanggal tanpa jam. Hari pertama dan terakhir termasuk di dalamnya.
 */
final readonly class DateRange
{
    public DateTimeImmutable $start;

    public DateTimeImmutable $end;

    /**
     * @throws InvalidArgumentException bila akhir mendahului awal
     */
    public function __construct(DateTimeImmutable $start, DateTimeImmutable $end)
    {
        $this->start = $start->setTime(0, 0);
        $this->end = $end->setTime(0, 0);

        if ($this->end < $this->start) {
            throw new InvalidArgumentException('Tanggal selesai tidak boleh sebelum tanggal mulai.');
        }
    }

    /**
     * Beririsan bila sedikitnya satu hari sama.
     */
    public function overlaps(self $other): bool
    {
        return $this->start <= $other->end && $other->start <= $this->end;
    }

    public function covers(self $other): bool
    {
        return $this->start <= $other->start && $other->end <= $this->end;
    }

    public function dayCount(): int
    {
        return (int) $this->start->diff($this->end)->days + 1;
    }

    /**
     * Jumlah rentang yang mencakup setiap hari di rentang ini. Hari tanpa rentang tidak disertakan.
     *
     * @param  iterable<self>  $ranges
     * @return array<string, int> Tanggal Y-m-d => jumlah
     */
    public function countPerDay(iterable $ranges): array
    {
        $counts = [];

        foreach ($ranges as $range) {
            $last = min($range->end, $this->end);

            for ($day = max($range->start, $this->start); $day <= $last; $day = $day->modify('+1 day')) {
                $key = $day->format('Y-m-d');
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        ksort($counts);

        return $counts;
    }
}
