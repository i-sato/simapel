<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Shared\WorkRegion;
use DateTimeImmutable;

final readonly class ExecutionInput
{
    /**
     * @param  array<int, TrainingInput>  $trainings  Kuncinya dipakai menunjuk isian yang salah
     */
    public function __construct(
        public string $location,
        public DeliveryMode $mode,
        public array $trainings,
        public ?int $locationBatch = null,
        public ?WorkRegion $region = null,
        public ?DateTimeImmutable $periodStart = null,
        public ?DateTimeImmutable $periodEnd = null,
    ) {}
}
