<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Pengajar pelatihan beserta institusinya, tanpa honor (B31).
 */
final readonly class Instructor
{
    public string $name;

    public ?string $institution;

    /**
     * @throws InvalidExecution
     */
    public function __construct(?string $name, ?string $institution = null)
    {
        $this->name = ShortText::from($name, 'Nama pengajar', 'name') ?? throw new InvalidExecution('Isi nama pengajar.', 'name');
        $this->institution = ShortText::from($institution, 'Institusi', 'institution');
    }
}
