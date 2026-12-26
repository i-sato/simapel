<?php

namespace Tests\Unit\Domain\Shared;

use App\Domain\Shared\DateRange;
use App\Domain\Shared\NameKey;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DateRangeTest extends TestCase
{
    private static function range(string $start, string $end): DateRange
    {
        return new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end));
    }

    #[DataProvider('overlaps')]
    public function test_overlap_includes_first_and_last_day(string $start, string $end, bool $expected): void
    {
        $period = self::range('2026-05-04', '2026-05-08');

        $this->assertSame($expected, $period->overlaps(self::range($start, $end)));
        $this->assertSame($expected, self::range($start, $end)->overlaps($period));
    }

    /**
     * @return array<string, array{string, string, bool}>
     */
    public static function overlaps(): array
    {
        return [
            'hari terakhir sama dengan hari pertama' => ['2026-05-08', '2026-05-10', true],
            'di dalam' => ['2026-05-05', '2026-05-05', true],
            'sehari setelahnya' => ['2026-05-09', '2026-05-10', false],
            'sehari sebelumnya' => ['2026-05-01', '2026-05-03', false],
        ];
    }

    public function test_counts_days_and_coverage_ignoring_time(): void
    {
        $period = self::range('2026-05-04 23:00', '2026-05-08 01:00');

        $this->assertSame(5, $period->dayCount());
        $this->assertTrue($period->covers(self::range('2026-05-04', '2026-05-08')));
        $this->assertFalse($period->covers(self::range('2026-05-04', '2026-05-09')));
    }

    public function test_counts_ranges_per_day_within_the_window(): void
    {
        $window = self::range('2026-05-01', '2026-05-31');

        $this->assertSame(
            ['2026-05-01' => 1, '2026-05-02' => 2, '2026-05-03' => 1],
            $window->countPerDay([self::range('2026-04-28', '2026-05-02'), self::range('2026-05-02', '2026-05-03'), self::range('2026-06-01', '2026-06-02')]),
        );
    }

    public function test_reversed_range_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        self::range('2026-05-08', '2026-05-04');
    }

    public function test_name_key_ignores_case_punctuation_and_spacing(): void
    {
        $this->assertSame('kab jepara', NameKey::of('  Kab.   JEPARA '));
    }
}
