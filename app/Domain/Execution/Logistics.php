<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Tempat, panitia daerah, dan penyedia. Hanya berlaku untuk pelaksanaan luring.
 */
final readonly class Logistics
{
    public ?string $trainingVenue;

    public ?string $openingVenue;

    public ?string $cateringProvider;

    public ?string $lodgingProvider;

    /**
     * @param  int|null  $localCommitteeCount  Jumlah panitia daerah (panda)
     *
     * @throws InvalidExecution
     */
    public function __construct(
        ?string $trainingVenue = null,
        ?string $openingVenue = null,
        public ?int $localCommitteeCount = null,
        ?string $cateringProvider = null,
        ?string $lodgingProvider = null,
    ) {
        if ($localCommitteeCount !== null && $localCommitteeCount < 0) {
            throw new InvalidExecution('Isi dengan angka 0 atau lebih.', 'local_committee_count');
        }

        $this->trainingVenue = ShortText::from($trainingVenue, 'Tempat pelatihan', 'training_venue');
        $this->openingVenue = ShortText::from($openingVenue, 'Tempat pembukaan', 'opening_venue');
        $this->cateringProvider = ShortText::from($cateringProvider, 'Penyedia katering', 'catering_provider');
        $this->lodgingProvider = ShortText::from($lodgingProvider, 'Penyedia penginapan', 'lodging_provider');
    }
}
