<?php

namespace Tests\Unit\Domain\Theme;

use App\Domain\Theme\InvalidTheme;
use App\Domain\Theme\Theme;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ThemeTest extends TestCase
{
    public function test_spelling_variants_share_one_key_and_spaces_are_tidied(): void
    {
        $theme = new Theme(1, '  Junior   Web Developer ');

        $this->assertSame('Junior Web Developer', $theme->name);
        $this->assertSame($theme->normalizedName(), new Theme(null, 'JUNIOR web-developer')->normalizedName());
        $this->assertNotSame($theme->normalizedName(), new Theme(null, 'Junior Web Developer 2')->normalizedName());
    }

    public function test_renaming_keeps_the_status(): void
    {
        $theme = new Theme(1, 'VD')->withActive(false)->rename('Visualisasi Data');

        $this->assertSame([1, 'Visualisasi Data', false], [$theme->id, $theme->name, $theme->isActive]);
    }

    #[DataProvider('invalidNames')]
    public function test_unusable_names_are_rejected(string $name): void
    {
        $this->expectException(InvalidTheme::class);
        new Theme(null, $name);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidNames(): array
    {
        return ['kosong' => ['  '], 'hanya tanda baca' => ['-.-'], 'terlalu panjang' => [str_repeat('a', Theme::MAX_NAME + 1)]];
    }
}
