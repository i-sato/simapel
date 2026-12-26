<?php

namespace App\Http\Support;

use App\Domain\Execution\TrainingStatus;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultTotals;
use App\Models\TrainingRecord;
use Illuminate\Support\Collection;

/**
 * Rekap pelatihan pada dasbor. Hanya hasil yang seluruh jumlahnya terisi yang dihitung.
 */
final readonly class TrainingSummary
{
    /** @var Collection<string, Collection<int, TrainingRecord>> Berkunci nilai TrainingStatus */
    private Collection $byStatus;

    /** @var Collection<int, TrainingRecord> */
    private Collection $filled;

    /**
     * @param  Collection<int, TrainingRecord>  $trainings  Memerlukan relasi waves dan result
     */
    public function __construct(Collection $trainings)
    {
        $this->byStatus = $trainings->groupBy(fn (TrainingRecord $training): string => $training->status()->value);
        $this->filled = $this->having(TrainingStatus::Finished)->filter(fn (TrainingRecord $training): bool => $training->participantResult()->isComplete($training->hasCertification()));
    }

    /**
     * @return Collection<int, TrainingRecord>
     */
    public function having(TrainingStatus $status): Collection
    {
        return $this->byStatus->get($status->value) ?? new Collection;
    }

    /**
     * @return array<string, int> Nilai TrainingStatus => jumlah; status tanpa pelatihan tidak disertakan
     */
    public function statusCounts(): array
    {
        $order = [TrainingStatus::Finished, TrainingStatus::Ongoing, TrainingStatus::Registration, TrainingStatus::Upcoming, TrainingStatus::Cancelled];

        return array_filter(array_combine(
            array_column($order, 'value'),
            array_map(fn (TrainingStatus $status): int => $this->having($status)->count(), $order),
        ));
    }

    public function finishedCount(?int $academyId = null): int
    {
        return $this->of($this->having(TrainingStatus::Finished), $academyId)->count();
    }

    public function filledCount(?int $academyId = null): int
    {
        return $this->of($this->filled, $academyId)->count();
    }

    public function totals(?int $academyId = null): ResultTotals
    {
        return new ResultTotals($this->of($this->filled, $academyId)->map(fn (TrainingRecord $training): ParticipantResult => $training->participantResult())->values()->all());
    }

    /**
     * @param  Collection<int, TrainingRecord>  $trainings
     * @return Collection<int, TrainingRecord>
     */
    private function of(Collection $trainings, ?int $academyId): Collection
    {
        return $academyId === null ? $trainings : $trainings->where('academy_id', $academyId);
    }
}
