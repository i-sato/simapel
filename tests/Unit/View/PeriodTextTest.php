<?php

namespace Tests\Unit\View;

use App\Domain\Shared\DateRange;
use App\View\PeriodText;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class PeriodTextTest extends TestCase
{
    #[DataProvider('periods')]
    public function test_repeats_only_what_differs(string $start, string $end, string $expected): void
    {
        $this->assertSame($expected, PeriodText::of(new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end))));
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function periods(): array
    {
        return [
            'satu hari' => ['2026-05-04', '2026-05-04', '4 Mei 2026'],
            'satu bulan' => ['2026-05-04', '2026-05-08', '4–8 Mei 2026'],
            'beda bulan' => ['2026-05-25', '2026-06-19', '25 Mei–19 Juni 2026'],
            'beda tahun' => ['2026-12-29', '2027-01-02', '29 Desember 2026–2 Januari 2027'],
        ];
    }

    public function test_missing_period(): void
    {
        $this->assertSame('Belum diisi', PeriodText::of(null));
    }

    public function test_short_form_drops_the_year_unless_it_is_needed(): void
    {
        $short = fn (string $start, string $end): string => PeriodText::short(new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end)));

        $this->assertSame(['4 Mei', '4–7 Mei', '27 April–27 Mei'], [$short('2026-05-04', '2026-05-04'), $short('2026-05-04', '2026-05-07'), $short('2026-04-27', '2026-05-27')]);
        $this->assertSame('29 Desember 2026–2 Januari 2027', $short('2026-12-29', '2027-01-02'));
    }
}
