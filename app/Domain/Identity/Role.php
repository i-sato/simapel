<?php

declare(strict_types=1);

namespace App\Domain\Identity;

/**
 * Peran global akun. Selama demo, seluruh pengelolaan data dilakukan Super Admin (B16, ADR 0012).
 */
enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Pegawai = 'pegawai';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Pegawai => 'Pegawai',
        };
    }

    public function isSuperAdmin(): bool
    {
        return $this === self::SuperAdmin;
    }

    /**
     * @return array<string, string> value => label, untuk pilihan formulir/CLI
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $role) {
            $options[$role->value] = $role->label();
        }

        return $options;
    }
}
