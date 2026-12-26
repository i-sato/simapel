<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

/**
 * Jenis bukti. Rekap memakai jenis karena nama bukti bebas diisi.
 */
enum EvidenceKind: string
{
    case Assignment = 'st';
    case Decree = 'sk';
    case Minutes = 'ba';
    case Catering = 'katering';
    case Lodging = 'penginapan';
    case Report = 'laporan';
    case Other = 'lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Assignment => 'ST',
            self::Decree => 'SK',
            self::Minutes => 'BA',
            self::Catering => 'Katering',
            self::Lodging => 'Penginapan',
            self::Report => 'Laporan',
            self::Other => 'Lainnya',
        };
    }
}
