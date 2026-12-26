<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Tautan pelatihan yang dapat diisi dari halaman detail, tanpa membuka formulir rencana.
 */
enum TrainingLink: string
{
    case Syllabus = 'silabus';
    case ParticipantList = 'daftar-peserta';

    public function label(): string
    {
        return match ($this) {
            self::Syllabus => 'silabus',
            self::ParticipantList => 'daftar peserta',
        };
    }
}
