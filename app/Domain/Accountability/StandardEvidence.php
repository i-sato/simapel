<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

use App\Domain\Execution\DeliveryMode;

/**
 * Baris daftar bukti standar: disalin ke pelaksanaan dan pelatihan baru, bukan dirujuk,
 * sehingga perubahannya tidak mengubah kelengkapan yang lama.
 */
final readonly class StandardEvidence
{
    public const MAX_POSITION = 999;

    public string $name;

    /**
     * @param  EvidenceRequirement|null  $onsite  Null berarti tidak dibuat untuk luring
     * @param  EvidenceRequirement|null  $remote  Null berarti tidak dibuat untuk daring dan mandiri
     *
     * @throws InvalidEvidence
     */
    public function __construct(
        public ?int $id,
        string $name,
        public EvidenceKind $kind,
        public EvidenceScope $scope,
        public ?EvidenceRequirement $onsite,
        public ?EvidenceRequirement $remote,
        public int $position,
    ) {
        if ($position < 1 || $position > self::MAX_POSITION) {
            throw new InvalidEvidence(sprintf('Urutan diisi dengan angka 1 sampai %d.', self::MAX_POSITION), 'position');
        }

        $this->name = EvidenceName::from($name);
    }

    public function requirementFor(DeliveryMode $mode): ?EvidenceRequirement
    {
        return $mode === DeliveryMode::Onsite ? $this->onsite : $this->remote;
    }

    /**
     * Salinan kosong untuk satu pelaksanaan atau pelatihan; null bila tidak dibuat pada mode ini.
     */
    public function copyFor(DeliveryMode $mode, int $executionId, ?int $trainingId): ?Evidence
    {
        $requirement = $this->requirementFor($mode);

        return $requirement === null ? null : new Evidence(
            id: null,
            executionId: $executionId,
            trainingId: $trainingId,
            kind: $this->kind,
            name: $this->name,
            requirement: $requirement,
            position: $this->position,
            standardId: $this->id,
        );
    }
}
