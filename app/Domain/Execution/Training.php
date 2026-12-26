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
    public const MAX_THEME = 200;

    public const MAX_URL = 500;

    public string $theme;

    public ?string $syllabusUrl;

    /**
     * @param  int|null  $batch  Batch akademi, bukan batch lokasi
     * @param  int|null  $hours  Jam pelajaran (JP)
     *
     * @throws InvalidExecution
     */
    public function __construct(
        public ?int $id,
        public int $academyId,
        string $theme,
        public TrainingLevel $level,
        public ?int $batch = null,
        public ?DateRange $dates = null,
        public ?int $targetParticipants = null,
        public ?int $hours = null,
        ?string $syllabusUrl = null,
        public TrainingTerms $terms = new TrainingTerms,
        public bool $isCancelled = false,
    ) {
        $theme = trim((string) preg_replace('/\s+/u', ' ', $theme));
        $syllabusUrl = trim((string) $syllabusUrl);

        if ($theme === '' || mb_strlen($theme) > self::MAX_THEME) {
            throw new InvalidExecution(sprintf('Tema wajib diisi, maksimal %d karakter.', self::MAX_THEME), 'theme');
        }

        foreach (['batch' => $batch, 'target_participants' => $targetParticipants, 'training_hours' => $hours] as $field => $number) {
            if ($number !== null && $number < 1) {
                throw new InvalidExecution('Isi dengan angka 1 atau lebih.', $field);
            }
        }

        if ($syllabusUrl !== '' && (! str_starts_with(strtolower($syllabusUrl), 'https://') || filter_var($syllabusUrl, FILTER_VALIDATE_URL) === false)) {
            throw new InvalidExecution('Tautan harus diawali https://.', 'syllabus_url');
        }

        if (mb_strlen($syllabusUrl) > self::MAX_URL) {
            throw new InvalidExecution(sprintf('Tautan maksimal %d karakter.', self::MAX_URL), 'syllabus_url');
        }

        $this->theme = $theme;
        $this->syllabusUrl = $syllabusUrl === '' ? null : $syllabusUrl;
    }

    /**
     * Status otomatis dari tanggal. Tanpa tanggal dianggap akan datang.
     */
    public static function statusOn(DateTimeImmutable $today, ?DateRange $dates, bool $isCancelled): TrainingStatus
    {
        $today = $today->setTime(0, 0);

        return match (true) {
            $isCancelled => TrainingStatus::Cancelled,
            $dates === null || $today < $dates->start => TrainingStatus::Upcoming,
            $today <= $dates->end => TrainingStatus::Ongoing,
            default => TrainingStatus::Finished,
        };
    }

    public function withCancelled(bool $cancelled): self
    {
        return new self(
            $this->id, $this->academyId, $this->theme, $this->level, $this->batch, $this->dates,
            $this->targetParticipants, $this->hours, $this->syllabusUrl, $this->terms, $cancelled,
        );
    }
}
