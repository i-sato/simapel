<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Jenis sertifikasi. Hanya dicatat; penerbitan sertifikat ditunda (ADR 0007).
 */
enum Certification: string
{
    case None = 'tidak_ada';
    case Skkni = 'skkni';
    case Global = 'global';
    case Industry = 'industri';

    public function label(): string
    {
        return match ($this) {
            self::None => 'Tidak ada',
            self::Skkni => 'SKKNI',
            self::Global => 'Global',
            self::Industry => 'Industri',
        };
    }
}
