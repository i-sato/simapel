<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Ketentuan pelatihan (Tabel 14 alur bisnis). Nilai awalnya mengikuti isi berkas TA 2026.
 */
final readonly class TrainingTerms
{
    public const MAX_CERTIFICATION_BODY = 150;

    /** LSP; selalu kosong bila tanpa sertifikasi. */
    public ?string $certificationBody;

    /**
     * @throws InvalidExecution
     */
    public function __construct(
        public TrainingMethod $method = TrainingMethod::SelfManaged,
        public TrainingAudience $audience = TrainingAudience::General,
        public TrainingZoning $zoning = TrainingZoning::WorkRegion,
        public SelectionFlow $selectionFlow = SelectionFlow::Administration,
        public bool $hasMidTest = false,
        public bool $hoursInSyllabus = true,
        public Certification $certification = Certification::None,
        ?string $certificationBody = null,
        public bool $certificateShowsScore = false,
    ) {
        $body = trim((string) $certificationBody);

        if (mb_strlen($body) > self::MAX_CERTIFICATION_BODY) {
            throw new InvalidExecution(sprintf('LSP maksimal %d karakter.', self::MAX_CERTIFICATION_BODY), 'certification_body');
        }

        $this->certificationBody = $body === '' || $certification === Certification::None ? null : $body;
    }
}
