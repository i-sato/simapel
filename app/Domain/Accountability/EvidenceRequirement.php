<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

/**
 * Sifat wajib suatu bukti dalam hitungan kelengkapan.
 */
enum EvidenceRequirement: string
{
    case Required = 'wajib';
    case RequiredAfterFinish = 'wajib_setelah_selesai';
    case Optional = 'opsional';

    public function label(): string
    {
        return match ($this) {
            self::Required => 'Wajib',
            self::RequiredAfterFinish => 'Wajib setelah selesai',
            self::Optional => 'Opsional',
        };
    }

    /**
     * Laporan baru dapat dibuat setelah pelatihan selesai, jadi baru dihitung sejak itu.
     */
    public static function forCustom(EvidenceKind $kind, bool $required): self
    {
        return match (true) {
            ! $required => self::Optional,
            $kind === EvidenceKind::Report => self::RequiredAfterFinish,
            default => self::Required,
        };
    }

    public function isCounted(bool $trainingFinished): bool
    {
        return $this === self::Required || ($this === self::RequiredAfterFinish && $trainingFinished);
    }
}
