<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

/**
 * Diturunkan dari tautan dan alasan, tidak disimpan. "Ada" berarti tautannya terisi;
 * isi berkasnya tidak diperiksa.
 */
enum EvidenceStatus: string
{
    case Available = 'ada';
    case Missing = 'belum_ada';
    case NotApplicable = 'tidak_berlaku';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Ada',
            self::Missing => 'Belum ada',
            self::NotApplicable => 'Tidak berlaku',
        };
    }
}
