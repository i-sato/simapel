<?php

namespace Tests\Support\Fakes;

use App\Application\Theme\Contracts\ThemeRepository;
use App\Domain\Theme\Theme;

final class InMemoryThemeRepository implements ThemeRepository
{
    /** @var array<int, Theme> */
    public array $themes = [];

    /**
     * Id tema bernama ini, didaftarkan lebih dulu bila belum ada.
     */
    public function seed(string $name): int
    {
        return (int) ($this->findByNormalizedName(new Theme(null, $name)->normalizedName())->id ?? $this->insert(new Theme(null, $name), 0));
    }

    public function find(int $id): ?Theme
    {
        return $this->themes[$id] ?? null;
    }

    public function findByNormalizedName(string $normalized): ?Theme
    {
        return array_find($this->themes, fn (Theme $theme): bool => $theme->normalizedName() === $normalized);
    }

    public function insert(Theme $theme, int $actorId): int
    {
        $id = count($this->themes) + 1;
        $this->themes[$id] = new Theme($id, $theme->name, $theme->isActive);

        return $id;
    }

    public function update(Theme $theme, int $actorId): void
    {
        $this->themes[(int) $theme->id] = $theme;
    }
}
