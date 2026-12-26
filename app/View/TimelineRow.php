<?php

namespace App\View;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\PlanStatus;
use App\Domain\Monitoring\TimelineWindow;
use App\Domain\Shared\DateRange;
use App\Models\ExecutionRecord;
use App\Models\FacilitationLetterRecord;
use App\Models\RegistrationWaveRecord;
use App\Models\TrainingRecord;
use Illuminate\Support\Collection;

/**
 * Satu pelaksanaan pada linimasa beserta batang pendaftaran dan pelatihannya.
 */
final readonly class TimelineRow
{
    private const NAMED_TRAININGS = 2;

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
    public static function build(Collection $trainings, TimelineWindow $window, bool $withRegistration): array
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
                    $bars[] = new TimelineBar(sprintf('%s (%s)', $training->title(), PeriodText::short($dates)), $span, $window->scale, $training);
                }
            }

            $bars = [...($withRegistration ? self::registrations($group, $window) : []), ...$bars];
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
     * Masa pendaftaran yang sama digabung dan selalu menyebut akademi dan temanya.
     *
     * @param  Collection<int, TrainingRecord>  $trainings
     * @return list<TimelineBar>
     */
    private static function registrations(Collection $trainings, TimelineWindow $window): array
    {
        /** @var array<string, array{period: DateRange, titles: list<string>}> $waves */
        $waves = [];

        foreach ($trainings as $training) {
            $training->waves->each(function (RegistrationWaveRecord $wave) use (&$waves, $training): void {
                $period = $wave->period();
                $key = $period->start->format('Ymd').$period->end->format('Ymd');
                $waves[$key] = ['period' => $period, 'titles' => [...($waves[$key]['titles'] ?? []), $training->title()]];
            });
        }

        ksort($waves);
        $bars = [];

        foreach ($waves as ['period' => $period, 'titles' => $titles]) {
            $span = $window->spanOf($period);

            if ($span !== null) {
                $bars[] = new TimelineBar(sprintf('Pendaftaran %s (%s)', self::titlesText($titles), PeriodText::short($period)), $span, $window->scale);
            }
        }

        return $bars;
    }

    /**
     * Mis. "GTA · VD, KDD · PDAI" atau "GTA · VD, KDD · PDAI, dan 3 lainnya" agar tetap muat di linimasa.
     *
     * @param  list<string>  $titles
     */
    private static function titlesText(array $titles): string
    {
        $titles = array_values(array_unique($titles));
        $hidden = count($titles) - self::NAMED_TRAININGS;

        return $hidden > 1
            ? implode(', ', array_slice($titles, 0, self::NAMED_TRAININGS)).", dan {$hidden} lainnya"
            : implode(', ', $titles);
    }
}
