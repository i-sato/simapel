<?php

namespace App\Http\Support;

use App\Domain\Accountability\Evidence;
use App\Domain\Monitoring\ActionList;
use App\Domain\Monitoring\MonitoredExecution;
use App\Domain\Monitoring\MonitoredTraining;
use App\Domain\Shared\DateRange;
use App\Models\EvidenceRecord;
use App\Models\ExecutionRecord;
use App\Models\FacilitationLetterRecord;
use App\Models\FiscalYearRecord;
use App\Models\RegistrationWaveRecord;
use App\Models\TrainingRecord;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

/**
 * Seluruh pelaksanaan pada tahun anggaran yang dipilih, dibaca satu kali per halaman untuk
 * panel Perlu tindakan, dasbor, dan kalender.
 */
final class MonitoredYear
{
    /** @var Collection<int, ExecutionRecord>|null */
    private ?Collection $executions = null;

    private ?ActionList $actions = null;

    public function __construct(private readonly SelectedFiscalYear $selected) {}

    public function year(): ?FiscalYearRecord
    {
        return $this->selected->current();
    }

    /**
     * @return Collection<int, ExecutionRecord> Berkunci id
     */
    public function executions(): Collection
    {
        if ($this->executions === null) {
            $this->executions = ExecutionRecord::query()
                ->where('fiscal_year_id', $this->year()?->id)
                ->with(['letters.partner', 'evidences', 'trainings' => ['academy', 'waves', 'evidences', 'result']])
                ->orderBy('starts_on')
                ->orderBy('id')
                ->get()
                ->keyBy('id');

            // Kelengkapan tiap pelatihan membaca SPF dan bukti pelaksanaannya.
            $this->executions->each(fn (ExecutionRecord $execution) => $execution->trainings->each->setRelation('execution', $execution));
        }

        return $this->executions;
    }

    /**
     * @return Collection<int, TrainingRecord> Termasuk yang dibatalkan
     */
    public function trainings(): Collection
    {
        return new Collection($this->executions()->flatMap(fn (ExecutionRecord $execution): Collection => $execution->trainings)->all());
    }

    /**
     * Dihitung satu kali per halaman, karena dasbor dan lonceng sama-sama memakainya.
     */
    public function actions(): ActionList
    {
        return $this->actions ??= ActionList::of($this->executions()->map($this->monitored(...)), CarbonImmutable::now());
    }

    private function monitored(ExecutionRecord $execution): MonitoredExecution
    {
        return new MonitoredExecution(
            $execution->id,
            $execution->plan_status,
            $execution->period(),
            $execution->letters->mapWithKeys(fn (FacilitationLetterRecord $letter): array => [$letter->id => $letter->status])->all(),
            $this->evidences($execution->evidences),
            $execution->trainings->map(fn (TrainingRecord $training): MonitoredTraining => new MonitoredTraining(
                $training->id,
                $training->dates(),
                $training->cancelled_at !== null,
                $training->waves->map(fn (RegistrationWaveRecord $wave): DateRange => $wave->period())->all(),
                $training->syllabus_url,
                $this->evidences($training->evidences),
                $training->participantResult()->isComplete($training->hasCertification()),
            ))->all(),
        );
    }

    /**
     * @param  Collection<int, EvidenceRecord>  $records
     * @return array<int, Evidence>
     */
    private function evidences(Collection $records): array
    {
        return $records->map(fn (EvidenceRecord $evidence): Evidence => $evidence->toDomain())->all();
    }
}
