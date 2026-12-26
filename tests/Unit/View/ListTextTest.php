<?php

namespace Tests\Unit\View;

use App\View\ListText;
use PHPUnit\Framework\TestCase;

final class ListTextTest extends TestCase
{
    public function test_names_are_joined_as_a_sentence(): void
    {
        $this->assertSame('A', ListText::join(['A']));
        $this->assertSame('A dan B', ListText::join(['A', 'B']));
        $this->assertSame('A, B, dan C', ListText::join(['A', 'B', 'C']));
    }

    public function test_shared_last_word_is_written_once(): void
    {
        $this->assertSame('BA, SK, dan ST Peserta', ListText::joinSharingLastWord(['BA Peserta', 'SK Peserta', 'ST Peserta']));
        $this->assertSame('SK dan ST Peserta', ListText::joinSharingLastWord(['SK Peserta', 'ST Peserta']));
        $this->assertSame('SK Peserta', ListText::joinSharingLastWord(['SK Peserta']));
        $this->assertSame('SK Peserta dan ST Pelatihan', ListText::joinSharingLastWord(['SK Peserta', 'ST Pelatihan']));
        $this->assertSame('Silabus dan Modul', ListText::joinSharingLastWord(['Silabus', 'Modul']));
    }
}
