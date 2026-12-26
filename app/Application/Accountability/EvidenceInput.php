<?php

declare(strict_types=1);

namespace App\Application\Accountability;

use App\Domain\Accountability\EvidenceKind;
use DateTimeImmutable;

final readonly class EvidenceInput
{
    /**
     * @param  EvidenceKind  $kind  Diabaikan saat mengubah bukti standar
     * @param  bool  $required  Diabaikan saat mengubah bukti standar
     */
    public function __construct(
        public string $name,
        public EvidenceKind $kind = EvidenceKind::Other,
        public bool $required = false,
        public ?string $url = null,
        public ?DateTimeImmutable $documentDate = null,
    ) {}
}
