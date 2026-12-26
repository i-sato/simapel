<?php

declare(strict_types=1);

namespace App\Domain\Theme;

use App\Domain\Shared\NameKey;

/**
 * Tema pelatihan. Berlaku lintas akademi dan tahun anggaran, sehingga cukup didaftarkan sekali.
 */
final readonly class Theme
{
    public const MAX_NAME = 200;

    public string $name;

    /**
     * @throws InvalidTheme
     */
    public function __construct(public ?int $id, string $name, public bool $isActive = true)
    {
        $name = trim((string) preg_replace('/\s+/u', ' ', $name));

        if (NameKey::of($name) === '' || mb_strlen($name) > self::MAX_NAME) {
            throw new InvalidTheme(sprintf('Nama tema wajib diisi, maksimal %d karakter.', self::MAX_NAME), 'theme_name');
        }

        $this->name = $name;
    }

    /**
     * Kunci pembanding untuk mencegah tema ganda.
     */
    public function normalizedName(): string
    {
        return NameKey::of($this->name);
    }

    /**
     * @throws InvalidTheme
     */
    public function rename(string $name): self
    {
        return new self($this->id, $name, $this->isActive);
    }

    public function withActive(bool $active): self
    {
        return new self($this->id, $this->name, $active);
    }
}
