<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\SecureLink;
use DateTimeImmutable;

/**
 * Satu bukti pertanggungjawaban berupa tautan. Bukti pada tingkat pelaksanaan berlaku
 * untuk semua pelatihan di dalamnya.
 */
final readonly class Evidence
{
    public const MAX_REASON = 500;

    public string $name;

    public ?string $url;

    public ?string $waiverReason;

    /**
     * @param  int|null  $trainingId  Null bila berlaku untuk seluruh pelaksanaan
     * @param  int|null  $standardId  Asal salinan; null bila ditambahkan pengguna
     * @param  string|null  $waiverReason  Terisi bila bukti ditandai tidak berlaku
     *
     * @throws InvalidEvidence
     */
    public function __construct(
        public ?int $id,
        public int $executionId,
        public ?int $trainingId,
        public EvidenceKind $kind,
        string $name,
        public EvidenceRequirement $requirement,
        public int $position,
        ?string $url = null,
        public ?DateTimeImmutable $documentDate = null,
        ?string $waiverReason = null,
        public ?int $standardId = null,
    ) {
        try {
            $this->url = SecureLink::from($url, 'url');
        } catch (InvalidExecution $invalid) {
            throw new InvalidEvidence($invalid->getMessage(), $invalid->field());
        }

        $this->name = EvidenceName::from($name);
        $this->waiverReason = $waiverReason;
    }

    public function status(): EvidenceStatus
    {
        return match (true) {
            $this->waiverReason !== null => EvidenceStatus::NotApplicable,
            $this->url !== null => EvidenceStatus::Available,
            default => EvidenceStatus::Missing,
        };
    }

    public function isStandard(): bool
    {
        return $this->standardId !== null;
    }

    /**
     * Belum pernah diisi, sehingga aman dilepas saat mode pelaksanaan berubah.
     */
    public function isBlank(): bool
    {
        return $this->url === null && $this->waiverReason === null;
    }

    public function isCounted(bool $trainingFinished): bool
    {
        return $this->waiverReason === null && $this->requirement->isCounted($trainingFinished);
    }

    /**
     * Mengubah isian. Jenis dan sifat wajib bukti standar tetap, agar kelengkapan tidak
     * dapat dinaikkan tanpa alasan; gunakan waive() bila buktinya memang tidak berlaku.
     *
     * @throws InvalidEvidence
     */
    public function describe(string $name, EvidenceKind $kind, bool $required, ?string $url, ?DateTimeImmutable $documentDate): self
    {
        return new self(
            $this->id, $this->executionId, $this->trainingId,
            $this->isStandard() ? $this->kind : $kind,
            $name,
            $this->isStandard() ? $this->requirement : EvidenceRequirement::forCustom($kind, $required),
            $this->position, $url, $documentDate, $this->waiverReason, $this->standardId,
        );
    }

    /**
     * Menandai tidak berlaku. Tautan yang sudah ada tetap disimpan.
     *
     * @throws InvalidEvidence
     */
    public function waive(string $reason): self
    {
        $reason = trim($reason);

        if ($reason === '' || mb_strlen($reason) > self::MAX_REASON) {
            throw new InvalidEvidence(sprintf('Alasan wajib diisi, maksimal %d karakter.', self::MAX_REASON), 'reason');
        }

        return $this->withWaiver($reason);
    }

    public function restore(): self
    {
        return $this->withWaiver(null);
    }

    /**
     * @throws InvalidEvidence
     */
    public function ensureRemovable(): void
    {
        if ($this->isStandard()) {
            throw new InvalidEvidence('Bukti standar tidak dapat dihapus. Tandai tidak berlaku bila tidak diperlukan.', 'evidence');
        }
    }

    private function withWaiver(?string $reason): self
    {
        return new self(
            $this->id, $this->executionId, $this->trainingId, $this->kind, $this->name, $this->requirement,
            $this->position, $this->url, $this->documentDate, $reason, $this->standardId,
        );
    }
}
