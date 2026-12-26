<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Pendaftaran satu pelatihan: kuota, gelombang, pembagian target, dan tautan daftar peserta.
 * Isi daftar peserta tidak pernah disimpan (B32).
 */
final readonly class Enrolment
{
    public ?string $participantListUrl;

    /** @var list<RegistrationWave> Terurut dari yang dibuka lebih dulu */
    public array $waves;

    /**
     * @param  array<int, RegistrationWave>  $waves
     * @param  list<RegionTarget>  $regionTargets
     *
     * @throws InvalidExecution
     */
    public function __construct(
        public ?int $quota = null,
        array $waves = [],
        public array $regionTargets = [],
        ?string $participantListUrl = null,
    ) {
        if ($quota !== null && $quota < 1) {
            throw new InvalidExecution('Isi dengan angka 1 atau lebih.', 'registration_quota');
        }

        usort($waves, fn (RegistrationWave $a, RegistrationWave $b): int => [$a->period->start, $a->period->end] <=> [$b->period->start, $b->period->end]);

        $this->waves = $waves;
        $this->participantListUrl = SecureLink::from($participantListUrl, 'participant_list_url');
    }
}
