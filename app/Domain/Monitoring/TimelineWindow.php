<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use App\Domain\Shared\DateRange;
use DateTimeImmutable;

/**
 * Rentang tanggal yang tampil pada linimasa: satu minggu (Senin sampai Minggu), atau tujuh
 * minggu dengan minggu acuan di tengah.
 */
final readonly class TimelineWindow
{
    public const COLUMNS = 7;

    private const WEEKS_BEFORE_ANCHOR = 3;

    /** Pada tampilan bulan, minggu terakhir tetap terlihat setelah digeser. */
    private const WEEKS_PER_STEP = 4;

    public DateRange $range;

    public function __construct(public TimelineScale $scale, public DateTimeImmutable $anchor)
    {
        $monday = $anchor->setTime(0, 0)->modify('monday this week');
        $start = $scale === TimelineScale::Week ? $monday : $monday->modify(sprintf('-%d weeks', self::WEEKS_BEFORE_ANCHOR));

        $this->range = new DateRange($start, $start->modify(sprintf('+%d days', self::COLUMNS * $scale->daysPerColumn() - 1)));
    }

    public function previous(): self
    {
        return new self($this->scale, $this->anchor->modify(sprintf('-%d weeks', $this->step())));
    }

    public function next(): self
    {
        return new self($this->scale, $this->anchor->modify(sprintf('+%d weeks', $this->step())));
    }

    /**
     * @return list<DateRange> Tujuh kolom, masing-masing satu hari atau satu minggu
     */
    public function columns(): array
    {
        $days = $this->scale->daysPerColumn();

        return array_map(function (int $index) use ($days): DateRange {
            $start = $this->range->start->modify(sprintf('+%d days', $index * $days));

            return new DateRange($start, $start->modify(sprintf('+%d days', $days - 1)));
        }, range(0, self::COLUMNS - 1));
    }

    /**
     * Letak rentang pada linimasa. Hari pertama linimasa bernomor 1.
     *
     * @return TimelineSpan|null Null bila seluruhnya di luar linimasa
     */
    public function spanOf(DateRange $dates): ?TimelineSpan
    {
        if (! $dates->overlaps($this->range)) {
            return null;
        }

        $first = max($dates->start, $this->range->start);
        $last = min($dates->end, $this->range->end);
        $position = fn (DateTimeImmutable $day): int => (int) $this->range->start->diff($day)->days + 1;

        return new TimelineSpan($position($first), $position($last), $dates->start < $this->range->start, $dates->end > $this->range->end);
    }

    /**
     * Jumlah minggu sekali geser.
     */
    public function step(): int
    {
        return $this->scale === TimelineScale::Week ? 1 : self::WEEKS_PER_STEP;
    }
}
