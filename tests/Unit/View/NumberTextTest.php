<?php

namespace Tests\Unit\View;

use App\Domain\Performance\IndicatorUnit;
use App\View\NumberText;
use PHPUnit\Framework\TestCase;

final class NumberTextTest extends TestCase
{
    public function test_numbers_follow_indonesian_format_and_never_hide_missing_data(): void
    {
        $this->assertSame(['1.250', '0', 'Belum diisi'], [NumberText::count(1250), NumberText::count(0), NumberText::count(null)]);
        $this->assertSame(['100%', '87,5%', '0%', 'Belum dapat dihitung'], array_map(NumberText::percent(...), [100.0, 87.5, 0.0, null]));
        $this->assertSame('1.200 orang', NumberText::inUnit(1200, IndicatorUnit::People));
        $this->assertSame('85,25%', NumberText::inUnit(85.25, IndicatorUnit::Percent));
        $this->assertSame('Belum diisi', NumberText::inUnit(null, IndicatorUnit::Percent));
    }
}
