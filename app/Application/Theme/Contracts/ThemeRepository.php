<?php

declare(strict_types=1);

namespace App\Application\Theme\Contracts;

use App\Domain\Theme\InvalidTheme;
use App\Domain\Theme\Theme;

interface ThemeRepository
{
    public function find(int $id): ?Theme;

    /**
     * Tema dengan nama yang sama setelah dinormalisasi (Theme::normalizedName).
     */
    public function findByNormalizedName(string $normalized): ?Theme;

    /**
     * @throws InvalidTheme Bila nama serupa baru saja didaftarkan pengguna lain
     */
    public function insert(Theme $theme, int $actorId): int;

    /**
     * @throws InvalidTheme Bila nama serupa baru saja didaftarkan pengguna lain
     */
    public function update(Theme $theme, int $actorId): void;
}
