<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Status SPF, sesuai pilihan pada berkas jadwal TA 2026, ditambah Tidak diperlukan (B82).
 */
enum LetterStatus: string
{
    case NotCreated = 'belum_dibuat';
    case Draft = 'draft';
    case Completed = 'selesai';
    case Sent = 'terkirim';
    case NotRequired = 'tidak_diperlukan';

    public function label(): string
    {
        return match ($this) {
            self::NotCreated => 'Belum dibuat',
            self::Draft => 'Draft',
            self::Completed => 'Selesai',
            self::Sent => 'Terkirim',
            self::NotRequired => 'Tidak diperlukan',
        };
    }

    /**
     * Masih perlu dikerjakan, sehingga ditagih pada kelengkapan dan daftar tindakan.
     */
    public function isPending(): bool
    {
        return $this !== self::Sent && $this !== self::NotRequired;
    }
}
