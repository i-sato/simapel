<?php

namespace Tests\Unit\Domain\Performance;

use App\Domain\Performance\IndicatorUnit;
use App\Domain\Performance\InvalidIndicator;
use App\Domain\Performance\PerformanceIndicator;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PerformanceIndicatorTest extends TestCase
{
    private static function indicator(IndicatorUnit $unit, ?float $target, ?float $realization, string $name = 'Indikator uji', bool $dated = true): PerformanceIndicator
    {
        return new PerformanceIndicator(1, 1, null, $name, $unit, $target, $realization, $dated ? new DateTimeImmutable('2026-06-30') : null);
    }

    public function test_achievement_compares_realization_with_target(): void
    {
        $this->assertSame(25.0, self::indicator(IndicatorUnit::People, 200, 50)->achievement());
        $this->assertSame(94.4, self::indicator(IndicatorUnit::Percent, 90, 85)->achievement());
        $this->assertSame(120.0, self::indicator(IndicatorUnit::People, 100, 120)->achievement());
    }

    public function test_achievement_is_unknown_without_a_usable_target_and_realization(): void
    {
        $this->assertNull(self::indicator(IndicatorUnit::People, null, 50)->achievement());
        $this->assertNull(self::indicator(IndicatorUnit::People, 0, 50)->achievement());
        $this->assertNull(self::indicator(IndicatorUnit::People, 200, null)->achievement());
        $this->assertFalse(self::indicator(IndicatorUnit::People, 0, null)->hasSameContentAs(self::indicator(IndicatorUnit::People, null, null)));
    }

    /**
     * @return array<string, array{callable(): mixed, string}>
     */
    public static function invalidIndicators(): array
    {
        return [
            'nama kosong' => [fn () => self::indicator(IndicatorUnit::People, 1, 1, '  '), 'name'],
            'persen di atas 100' => [fn () => self::indicator(IndicatorUnit::Percent, 101, 1), 'target'],
            'orang tidak bulat' => [fn () => self::indicator(IndicatorUnit::People, 10, 1.5), 'realization'],
            'realisasi negatif' => [fn () => self::indicator(IndicatorUnit::People, 10, -1), 'realization'],
            'realisasi tanpa tanggal' => [fn () => self::indicator(IndicatorUnit::People, 10, 0, dated: false), 'data_date'],
        ];
    }

    /**
     * @param  callable(): mixed  $create
     */
    #[DataProvider('invalidIndicators')]
    public function test_invalid_indicators_are_rejected_with_the_field(callable $create, string $field): void
    {
        try {
            $create();
            $this->fail('Indikator yang salah seharusnya ditolak.');
        } catch (InvalidIndicator $invalid) {
            $this->assertSame($field, $invalid->field());
        }
    }
}
