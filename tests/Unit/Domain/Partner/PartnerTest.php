<?php

namespace Tests\Unit\Domain\Partner;

use App\Domain\Partner\InvalidPartner;
use App\Domain\Partner\Partner;
use App\Domain\Shared\WorkRegion;
use PHPUnit\Framework\TestCase;

final class PartnerTest extends TestCase
{
    public function test_names_are_tidied_and_normalized_for_duplicate_check(): void
    {
        $partner = new Partner(null, "  PT.  Maju\tJaya ", WorkRegion::Bali);

        $this->assertSame('PT. Maju Jaya', $partner->name);
        $this->assertSame('pt maju jaya', $partner->normalizedName());
        $this->assertSame(Partner::normalize('pt maju-jaya'), $partner->normalizedName());
        $this->assertSame('universitas gadjah mada', Partner::normalize('Universitas  Gadjah Mada!'));
        $this->assertSame(WorkRegion::Diy, $partner->rename('PT Maju Jaya', WorkRegion::Diy)->region);
    }

    public function test_name_is_required_and_limited(): void
    {
        foreach (['  ', str_repeat('a', Partner::MAX_NAME + 1)] as $name) {
            try {
                new Partner(null, $name, WorkRegion::Diy);
                $this->fail('Nama mitra tidak valid seharusnya ditolak.');
            } catch (InvalidPartner $exception) {
                $this->assertSame('partner_name', $exception->field());
            }
        }
    }
}
