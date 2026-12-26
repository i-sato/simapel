<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

/**
 * Letak satu batang pada linimasa, dalam nomor hari.
 */
final readonly class TimelineSpan
{
    public function __construct(
        public int $firstDay,
        public int $lastDay,
        public bool $startsBefore,
        public bool $endsAfter,
    ) {}

    public function dayCount(): int
    {
        return $this->lastDay - $this->firstDay + 1;
    }
}
