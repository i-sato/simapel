<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Theme\Contracts\ThemeRepository;
use App\Domain\Theme\InvalidTheme;
use App\Domain\Theme\Theme;
use App\Models\ThemeRecord;
use Illuminate\Database\UniqueConstraintViolationException;

final class EloquentThemeRepository implements ThemeRepository
{
    public function find(int $id): ?Theme
    {
        return $this->toDomain(ThemeRecord::query()->find($id));
    }

    public function findByNormalizedName(string $normalized): ?Theme
    {
        return $this->toDomain(ThemeRecord::query()->where('normalized_name', $normalized)->first());
    }

    public function insert(Theme $theme, int $actorId): int
    {
        return $this->unlessDuplicate(fn (): int => ThemeRecord::query()->create([...$this->attributes($theme), 'created_by' => $actorId, 'updated_by' => $actorId])->id);
    }

    public function update(Theme $theme, int $actorId): void
    {
        $this->unlessDuplicate(fn (): bool => ThemeRecord::query()->findOrFail($theme->id)->update([...$this->attributes($theme), 'updated_by' => $actorId]));
    }

    /**
     * @template TValue
     *
     * @param  callable(): TValue  $write
     * @return TValue
     *
     * @throws InvalidTheme
     */
    private function unlessDuplicate(callable $write): mixed
    {
        try {
            return $write();
        } catch (UniqueConstraintViolationException) {
            throw new InvalidTheme('Tema serupa sudah terdaftar.', 'theme_name');
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(Theme $theme): array
    {
        return ['name' => $theme->name, 'normalized_name' => $theme->normalizedName(), 'is_active' => $theme->isActive];
    }

    private function toDomain(?ThemeRecord $record): ?Theme
    {
        return $record === null ? null : new Theme($record->id, $record->name, $record->is_active);
    }
}
