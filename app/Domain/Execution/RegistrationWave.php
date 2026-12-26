<?php

declare(strict_types=1);

namespace App\Domain\Execution;

use App\Domain\Shared\DateRange;
use DateTimeImmutable;

/**
 * Satu gelombang pendaftaran. Boleh melewati tanggal mulai pelatihan.
 */
final readonly class RegistrationWave
{
    public ?string $url;

    /**
     * @throws InvalidExecution
     */
    public function __construct(public DateRange $period, ?string $url = null)
    {
        $this->url = SecureLink::from($url, 'url');
    }

    /**
     * @throws InvalidExecution bila salah satu tanggal kosong atau urutannya terbalik
     */
    public static function between(?DateTimeImmutable $opensOn, ?DateTimeImmutable $closesOn, ?string $url): self
    {
        if ($opensOn === null) {
            throw new InvalidExecution('Isi tanggal buka.', 'opens_on');
        }

        if ($closesOn === null) {
            throw new InvalidExecution('Isi tanggal tutup.', 'closes_on');
        }

        if ($closesOn < $opensOn) {
            throw new InvalidExecution('Tanggal tutup tidak boleh sebelum tanggal buka.', 'closes_on');
        }

        return new self(new DateRange($opensOn, $closesOn), $url);
    }
}
