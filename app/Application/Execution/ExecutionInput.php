<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Logistics;
use App\Domain\Shared\WorkRegion;
use DateTimeImmutable;

final readonly class ExecutionInput
{
    /**
     * @param  array<int, TrainingInput>  $trainings  Kuncinya dipakai menunjuk isian yang salah
     * @param  array<int, int>  $partnerIds  Mitra penerima SPF
     * @param  array<int, int>  $committeeIds  Pegawai panitia balai
     */
    public function __construct(
        public string $location,
        public DeliveryMode $mode,
        public array $trainings,
        public ?int $locationBatch = null,
        public ?WorkRegion $region = null,
        public ?DateTimeImmutable $periodStart = null,
        public ?DateTimeImmutable $periodEnd = null,
        public array $partnerIds = [],
        public array $committeeIds = [],
        public Logistics $logistics = new Logistics,
    ) {}
}
