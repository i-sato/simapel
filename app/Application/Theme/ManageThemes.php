<?php

declare(strict_types=1);

namespace App\Application\Theme;

use App\Application\Audit\Contracts\AuditTrail;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Application\Theme\Contracts\ThemeRepository;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Theme\InvalidTheme;
use App\Domain\Theme\Theme;

/**
 * Super Admin mengelola daftar tema. Tema tidak dihapus karena pelatihan lama merujuknya.
 */
final readonly class ManageThemes
{
    public function __construct(
        private SuperAdminGuard $guard,
        private ThemeRepository $themes,
        private AuditTrail $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidTheme
     */
    public function add(int $actorId, string $name): int
    {
        $this->guard->ensure($actorId);

        return $this->transaction->run(function () use ($actorId, $name): int {
            $theme = new Theme(null, $name);
            $this->ensureUnique($theme);

            $id = $this->themes->insert($theme, $actorId);
            $this->record(AuditEventType::ThemeCreated, sprintf('Tema "%s" ditambahkan.', $theme->name), $id, $actorId, ['name' => $theme->name]);

            return $id;
        });
    }

    /**
     * Nama baru juga berlaku pada pelatihan yang sudah memakai tema ini.
     *
     * @throws AccessDenied|InvalidTheme
     */
    public function rename(int $actorId, int $themeId, string $name): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $themeId, $name): void {
            $current = $this->get($themeId);
            $theme = $current->rename($name);
            $this->ensureUnique($theme);

            if ($theme->name === $current->name) {
                return;
            }

            $this->themes->update($theme, $actorId);
            $this->record(
                AuditEventType::ThemeUpdated, sprintf('Tema "%s" diubah menjadi "%s".', $current->name, $theme->name), $themeId, $actorId,
                ['old_name' => $current->name, 'new_name' => $theme->name],
            );
        });
    }

    /**
     * Tema nonaktif tidak dapat dipilih lagi, tetapi tetap tercatat pada pelatihan lama.
     *
     * @throws AccessDenied|InvalidTheme
     */
    public function setActive(int $actorId, int $themeId, bool $active): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $themeId, $active): void {
            $current = $this->get($themeId);

            if ($current->isActive === $active) {
                return;
            }

            $this->themes->update($current->withActive($active), $actorId);
            $this->record(
                AuditEventType::ThemeUpdated, sprintf('Tema "%s" %s.', $current->name, $active ? 'diaktifkan' : 'dinonaktifkan'), $themeId, $actorId,
                ['is_active' => $active],
            );
        });
    }

    private function get(int $themeId): Theme
    {
        return $this->themes->find($themeId) ?? throw new InvalidTheme('Tema tidak ditemukan.', 'theme_name');
    }

    private function ensureUnique(Theme $theme): void
    {
        $duplicate = $this->themes->findByNormalizedName($theme->normalizedName());

        if ($duplicate !== null && $duplicate->id !== $theme->id) {
            throw new InvalidTheme(sprintf('Tema serupa sudah terdaftar: "%s".', $duplicate->name), 'theme_name');
        }
    }

    /**
     * @param  array<string, scalar|null>  $context
     */
    private function record(AuditEventType $type, string $description, int $themeId, int $actorId, array $context): void
    {
        $this->audit->record(new AuditEvent(
            type: $type, description: $description, actorId: $actorId, subjectType: 'theme', subjectId: $themeId, context: $context,
        ));
    }
}
