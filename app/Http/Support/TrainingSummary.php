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
    /** @var Collection<int, TrainingRecord> */
    public Collection $finished;

    /** @var Collection<int, TrainingRecord> */
    private Collection $filled;

    /**
     * @param  Collection<int, TrainingRecord>  $trainings  Memerlukan relasi waves dan result
     */
    public function __construct(private Collection $trainings)
    {
        $this->finished = $trainings->filter(fn (TrainingRecord $training): bool => $training->status() === TrainingStatus::Finished);
        $this->filled = $this->finished->filter(fn (TrainingRecord $training): bool => $training->participantResult()->isComplete($training->hasCertification()));
    }

    /**
     * @return array<string, int> Nilai TrainingStatus => jumlah; status tanpa pelatihan tidak disertakan
     */
    public function statusCounts(): array
    {
        $counts = $this->trainings->countBy(fn (TrainingRecord $training): string => $training->status()->value);
        $order = [TrainingStatus::Finished, TrainingStatus::Ongoing, TrainingStatus::Registration, TrainingStatus::Upcoming, TrainingStatus::Cancelled];

        return array_filter(array_combine(
            array_column($order, 'value'),
            array_map(fn (TrainingStatus $status): int => (int) $counts->get($status->value, 0), $order),
        ));
    }

    public function finishedCount(?int $academyId = null): int
    {
        return $this->of($this->finished, $academyId)->count();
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
