<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Surat Permohonan Fasilitasi (SPF) kepada satu mitra. Satu pelaksanaan dapat memiliki beberapa SPF.
 */
final readonly class FacilitationLetter
{
    public ?string $url;

    /**
     * @param  int|null  $creatorId  Pegawai pembuat SPF
     *
     * @throws InvalidExecution
     */
    public function __construct(
        public int $partnerId,
        public LetterStatus $status = LetterStatus::NotCreated,
        public ?int $creatorId = null,
        ?string $url = null,
    ) {
        $this->url = SecureLink::from($url, 'letter_url');
    }

    /**
     * SPF yang sudah dikerjakan tidak boleh hilang hanya karena mitranya dilepas dari formulir.
     */
    public function isStarted(): bool
    {
        return ! in_array($this->status, [LetterStatus::NotCreated, LetterStatus::NotRequired], true) || $this->url !== null;
    }
}
