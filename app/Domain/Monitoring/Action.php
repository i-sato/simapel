<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use DateTimeImmutable;

/**
 * Satu hal yang perlu ditindaklanjuti. Hilang setelah datanya dilengkapi, bukan setelah dibaca.
 */
final readonly class Action
{
    /**
     * @param  int|null  $trainingId  Null bila berlaku untuk seluruh pelaksanaan
     * @param  list<string>  $missing  Nama bukti yang belum ada
     * @param  int|null  $subjectId  Bukti atau SPF pertama yang perlu diisi
     * @param  DateTimeImmutable|null  $startsOn  Hari pertama pelatihan yang menjadi acuan
     * @param  DateTimeImmutable|null  $registrationClosesOn  Terisi selama pendaftaran masih dibuka
     */
    public function __construct(
        public ActionKind $kind,
        public int $executionId,
        public ?int $trainingId = null,
        public ?Urgency $urgency = null,
        public array $missing = [],
        public ?int $subjectId = null,
        public ?DateTimeImmutable $startsOn = null,
        public ?DateTimeImmutable $registrationClosesOn = null,
    ) {}

    /**
     * Urutan pada dasbor: Prioritas, rencana, Perlu disiapkan, Perlu dilengkapi, SPF, bukti lain,
     * lalu hasil peserta (B38). Yang akan datang diurutkan dari yang terdekat, yang sudah
     * dimulai dari yang paling baru.
     *
     * @return array{int, int}
     */
    public function rank(): array
    {
        $start = $this->startsOn?->getTimestamp() ?? 0;

        return match (true) {
            $this->urgency === Urgency::Priority => [1, $start],
            $this->kind->group() === ActionGroup::Plan => [2, $start],
            $this->urgency === Urgency::Upcoming => [3, $start],
            $this->urgency === Urgency::Started => [4, -$start],
            $this->kind->group() === ActionGroup::FacilitationLetter => [5, $start],
            $this->kind->group() === ActionGroup::OtherEvidence => [6, -$start],
            default => [7, $start],
        };
    }
}
