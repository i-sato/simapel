<?php

declare(strict_types=1);

namespace App\Domain\Execution;

use App\Domain\Shared\DateRange;
use DateTimeImmutable;

/**
 * Pelatihan di dalam satu pelaksanaan: akademi, tema, level, dan tanggalnya sendiri.
 */
final readonly class Training
{
    public ?string $syllabusUrl;

    /** @var list<int> */
    public array $adminIds;

    /**
     * @param  string  $theme  Nama tema saat dibaca; sumbernya daftar tema
     * @param  int|null  $batch  Batch akademi, bukan batch lokasi
     * @param  int|null  $hours  Jam pelajaran (JP)
     * @param  array<int, int>  $adminIds  Pegawai yang menjadi admin utama Digitalent, boleh lebih dari satu
     * @param  list<Instructor>  $instructors
     *
     * @throws InvalidExecution
     */
    public function __construct(
        public ?int $id,
        public int $academyId,
        public int $themeId,
        public string $theme,
        public TrainingLevel $level,
        public ?int $batch = null,
        public ?DateRange $dates = null,
        public ?int $targetParticipants = null,
        public ?int $hours = null,
        ?string $syllabusUrl = null,
        public TrainingTerms $terms = new TrainingTerms,
        public bool $isCancelled = false,
        public Enrolment $enrolment = new Enrolment,
        array $adminIds = [],
        public array $instructors = [],
    ) {
        foreach (['batch' => $batch, 'target_participants' => $targetParticipants, 'training_hours' => $hours] as $field => $number) {
            if ($number !== null && $number < 1) {
                throw new InvalidExecution('Isi dengan angka 1 atau lebih.', $field);
            }
        }

        $this->syllabusUrl = SecureLink::from($syllabusUrl, 'syllabus_url');
        $this->adminIds = IdList::from($adminIds);
    }

    /**
     * Batch berikutnya untuk tema dan level yang sama pada satu tahun anggaran.
     *
     * @param  int|null  $highest  Batch terbesar yang sudah tercatat, termasuk draf dan yang dibatalkan
     */
    public static function nextBatch(?int $highest): int
    {
        return ($highest ?? 0) + 1;
    }

    /**
     * Status otomatis dari tanggal. Pelatihan yang sudah mulai tetap "Berjalan" walau
     * masih ada gelombang pendaftaran yang dibuka.
     *
     * @param  array<int, DateRange>  $waves  Periode tiap gelombang pendaftaran
     */
    public static function statusOn(DateTimeImmutable $today, ?DateRange $dates, bool $isCancelled, array $waves = []): TrainingStatus
    {
        $today = $today->setTime(0, 0);

        return match (true) {
            $isCancelled => TrainingStatus::Cancelled,
            $dates !== null && $today > $dates->end => TrainingStatus::Finished,
            $dates !== null && $today >= $dates->start => TrainingStatus::Ongoing,
            self::isRegistrationOpen($today, $waves) => TrainingStatus::Registration,
            default => TrainingStatus::Upcoming,
        };
    }

    /**
     * @param  array<int, DateRange>  $waves
     */
    public static function isRegistrationOpen(DateTimeImmutable $today, array $waves): bool
    {
        $today = $today->setTime(0, 0);

        return array_any($waves, fn (DateRange $wave): bool => $wave->start <= $today && $today <= $wave->end);
    }

    /**
     * Gelombang yang akan dibuka berikutnya, dipakai untuk menerangkan masa jeda antargelombang.
     *
     * @param  array<int, DateRange>  $waves  Terurut dari yang dibuka lebih dulu
     * @return int|null Kunci gelombang pada $waves
     */
    public static function nextWave(DateTimeImmutable $today, array $waves): ?int
    {
        $today = $today->setTime(0, 0);

        return array_find_key($waves, fn (DateRange $wave): bool => $wave->start > $today);
    }

    public function isAdministeredBy(int $employeeId): bool
    {
        return in_array($employeeId, $this->adminIds, true);
    }

    /**
     * @throws InvalidExecution
     */
    public function withLink(TrainingLink $link, ?string $url): self
    {
        $url = SecureLink::from($url, 'url');

        return new self(
            $this->id, $this->academyId, $this->themeId, $this->theme, $this->level, $this->batch, $this->dates, $this->targetParticipants, $this->hours,
            $link === TrainingLink::Syllabus ? $url : $this->syllabusUrl,
            $this->terms, $this->isCancelled,
            $link === TrainingLink::ParticipantList
                ? new Enrolment($this->enrolment->quota, $this->enrolment->waves, $this->enrolment->regionTargets, $url)
                : $this->enrolment,
            $this->adminIds, $this->instructors,
        );
    }

    public function withCancelled(bool $cancelled): self
    {
        return new self(
            $this->id, $this->academyId, $this->themeId, $this->theme, $this->level, $this->batch, $this->dates,
            $this->targetParticipants, $this->hours, $this->syllabusUrl, $this->terms, $cancelled,
            $this->enrolment, $this->adminIds, $this->instructors,
        );
    }
}
