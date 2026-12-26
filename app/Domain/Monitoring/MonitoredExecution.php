<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

use App\Domain\Accountability\Evidence;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\PlanStatus;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;

/**
 * Data satu pelaksanaan yang diperlukan untuk menyusun tindakan.
 */
final readonly class MonitoredExecution
{
    /**
     * @param  array<int, LetterStatus>  $letters  Id SPF => status
     * @param  array<int, Evidence>  $evidences  Bukti yang berlaku untuk seluruh pelaksanaan
     * @param  array<int, MonitoredTraining>  $trainings
     */
    public function __construct(
        public int $id,
        public PlanStatus $planStatus,
        public ?DateRange $period,
        public array $letters,
        public array $evidences,
        public array $trainings,
    ) {}

    /**
     * @return array<int, MonitoredTraining> Tanpa pelatihan yang dibatalkan
     */
    public function activeTrainings(): array
    {
        return array_filter($this->trainings, fn (MonitoredTraining $training): bool => ! $training->isCancelled);
    }

    /**
     * Hari pertama pelatihan yang paling awal dimulai.
     */
    public function firstTrainingDay(): ?DateTimeImmutable
    {
        $starts = array_filter(array_map(fn (MonitoredTraining $training): ?DateTimeImmutable => $training->dates?->start, $this->activeTrainings()));

        return $starts === [] ? null : min($starts);
    }
}
