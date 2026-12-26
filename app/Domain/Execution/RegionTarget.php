<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Bagian target peserta untuk satu wilayah atau kabupaten/kota, mis. "DIY" 500 orang.
 */
final readonly class RegionTarget
{
    public string $area;

    public int $participants;

    /**
     * @throws InvalidExecution
     */
    public function __construct(?string $area, ?int $participants)
    {
        $this->area = ShortText::from($area, 'Wilayah', 'area') ?? throw new InvalidExecution('Isi nama wilayah.', 'area');

        if ($participants === null || $participants < 1) {
            throw new InvalidExecution('Isi dengan angka 1 atau lebih.', 'participants');
        }

        $this->participants = $participants;
    }
}
