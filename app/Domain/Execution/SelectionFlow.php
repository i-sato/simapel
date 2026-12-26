<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Alur seleksi peserta.
 */
enum SelectionFlow: string
{
    case Administration = 'administrasi';
    case AdministrationThenSubstance = 'administrasi_substansi';
    case SubstanceThenAdministration = 'substansi_administrasi';

    public function label(): string
    {
        return match ($this) {
            self::Administration => 'Administrasi',
            self::AdministrationThenSubstance => 'Administrasi lalu substansi',
            self::SubstanceThenAdministration => 'Substansi lalu administrasi',
        };
    }
}
