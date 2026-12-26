<?php

namespace App\View;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\PlanStatus;
use App\Domain\Monitoring\TimelineWindow;
use App\Models\ExecutionRecord;
use App\Models\FacilitationLetterRecord;
use App\Models\TrainingRecord;
use Illuminate\Support\Collection;

/**
 * Satu pelaksanaan pada linimasa beserta batang pendaftaran dan pelatihannya.
 */
final readonly class TimelineRow
{
    /**
     * @param  Collection<int, TrainingRecord>  $trainings  Pelatihan yang tampil pada rentang ini
     * @param  list<TimelineBar>  $bars
     */
    private function __construct(public ExecutionRecord $execution, public Collection $trainings, public array $bars) {}

    /**
     * Pelatihan yang dibatalkan tidak ditampilkan. Pelaksanaan tanpa apa pun pada rentang ini dilewati.
     *
     * @param  Collection<int, TrainingRecord>  $trainings  Memerlukan relasi execution, academy, dan waves
     * @return list<self>
     */
    public static function build(Collection $trainings, TimelineWindow $window): array
    {
        $rows = [];
        $groups = $trainings->whereNull('cancelled_at')
            ->sortBy(fn (TrainingRecord $training): array => [$training->starts_on?->getTimestamp() ?? 0, $training->id])
            ->groupBy('execution_id');

        foreach ($groups as $group) {
            $bars = [];

            foreach ($group as $training) {
                $dates = $training->dates();
                $span = $dates === null ? null : $window->spanOf($dates);

                if ($dates !== null && $span !== null) {
                    $bars[] = new TimelineBar(sprintf('%s (%s)', $training->title(), PeriodText::short($dates)), $span, $window->scale, $training, $dates);
                }
            }

            $bars = [...self::registrations($group, $window), ...$bars];
            $execution = $group->firstOrFail()->execution;
            $period = $execution->period();

            if ($bars !== [] || ($period !== null && $window->spanOf($period) !== null)) {
                $rows[] = new self($execution, $group, $bars);
            }
        }

        return $rows;
    }

    /**
     * Mis. "4–8 Mei 2026 · 3 pelatihan · Mandiri · Rencana: Draf".
     */
    public function note(): string
    {
        return implode(' · ', array_filter([
            PeriodText::of($this->execution->period()),
            $this->trainings->count().' pelatihan',
            $this->execution->delivery_mode === DeliveryMode::Onsite ? null : $this->execution->delivery_mode->label(),
            $this->execution->plan_status === PlanStatus::Approved ? null : 'Rencana: '.$this->execution->plan_status->label(),
        ]));
    }

    /**
     * Mitra penerima SPF, atau tempat pelatihannya selama mitra belum dipilih.
     */
    public function partnerText(): string
    {
        return $this->execution->letters->map(fn (FacilitationLetterRecord $letter): string => $letter->partner->name)->implode(', ')
            ?: $this->execution->training_venue ?? 'Mitra belum dipilih';
    }

    /**
     * Satu batang per gelombang pendaftaran, agar tiap pelatihan dapat dibuka. Terurut dari yang lebih dulu dibuka.
     *
     * @param  Collection<int, TrainingRecord>  $trainings
     * @return list<TimelineBar>
     */
    private static function registrations(Collection $trainings, TimelineWindow $window): array
    {
        $bars = [];

        foreach ($trainings as $training) {
            foreach ($training->waves as $wave) {
                $period = $wave->period();
                $span = $window->spanOf($period);

                if ($span !== null) {
                    $bars[] = new TimelineBar(sprintf('Pendaftaran %s (%s)', $training->title(), PeriodText::short($period)), $span, $window->scale, $training, $period, isRegistration: true);
                }
            }
        }

        usort($bars, fn (TimelineBar $one, TimelineBar $other): int => $one->period->start <=> $other->period->start);

        return $bars;
    }
}
