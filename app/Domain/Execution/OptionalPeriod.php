<?php

declare(strict_types=1);

namespace App\Domain\Execution;

use App\Domain\Shared\DateRange;
use DateTimeImmutable;

/**
 * Membentuk rentang dari dua isian tanggal yang boleh sama-sama kosong.
 */
final class OptionalPeriod
{
    /**
     * @throws InvalidExecution bila hanya satu tanggal terisi atau urutannya terbalik
     */
    public static function from(?DateTimeImmutable $start, ?DateTimeImmutable $end, string $startField, string $endField): ?DateRange
    {
        if ($start === null && $end === null) {
            return null;
        }

        if ($start === null) {
            throw new InvalidExecution('Isi tanggal mulai.', $startField);
        }

        if ($end === null) {
            throw new InvalidExecution('Isi tanggal selesai.', $endField);
        }

        if ($end < $start) {
            throw new InvalidExecution('Tanggal selesai tidak boleh sebelum tanggal mulai.', $endField);
        }

        return new DateRange($start, $end);
    }
}
