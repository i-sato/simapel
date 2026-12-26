<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

/**
 * Kelompok pada panel Perlu tindakan, sesuai urutan tampil (B38).
 */
enum ActionGroup: string
{
    case Plan = 'rencana';
    case ParticipantLetters = 'surat_peserta';
    case FacilitationLetter = 'spf';
    case OtherEvidence = 'bukti_lain';
    case Result = 'hasil';

    public function label(): string
    {
        return match ($this) {
            self::Plan => 'Rencana',
            self::ParticipantLetters => 'BA, SK, dan ST Peserta',
            self::FacilitationLetter => 'SPF',
            self::OtherEvidence => 'Bukti lain',
            self::Result => 'Hasil peserta',
        };
    }
}
