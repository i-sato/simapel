<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use App\Domain\Accountability\Evidence;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;

/**
 * Data satu pelatihan yang diperlukan untuk menyusun tindakan.
 */
final readonly class MonitoredTraining
{
    /**
     * @param  array<int, DateRange>  $waves  Gelombang pendaftaran
     * @param  array<int, Evidence>  $evidences  Bukti khusus pelatihan ini
     * @param  bool  $hasCompleteResult  Seluruh jumlah hasil peserta sudah terisi
     */
    public function __construct(
        public int $id,
        public ?DateRange $dates,
        public bool $isCancelled,
        public array $waves,
        public ?string $syllabusUrl,
        public array $evidences,
        public bool $hasCompleteResult,
    ) {}

    public function isFinished(DateTimeImmutable $today): bool
    {
        return Training::statusOn($today, $this->dates, $this->isCancelled, $this->waves) === TrainingStatus::Finished;
    }

    /**
     * Tanggal tutup gelombang yang sedang dibuka; yang paling akhir bila beberapa gelombang beririsan.
     */
    public function registrationClosesOn(DateTimeImmutable $today): ?DateTimeImmutable
    {
        $open = array_filter($this->waves, fn (DateRange $wave): bool => Training::isRegistrationOpen($today, [$wave]));

        return $open === [] ? null : max(array_map(fn (DateRange $wave): DateTimeImmutable => $wave->end, $open));
    }
}
