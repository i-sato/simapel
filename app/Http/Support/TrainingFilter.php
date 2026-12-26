<?php

namespace App\Http\Support;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Shared\WorkRegion;
use App\Models\AcademyRecord;
use App\Models\FiscalYearRecord;
use App\Models\TrainingRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Penyaring akademi, wilayah, dan mode pada dasbor dan kalender. Nilai yang tidak dikenal diabaikan.
 */
final readonly class TrainingFilter
{
    /**
     * @param  Collection<int, AcademyRecord>  $academies
     */
    private function __construct(
        public Collection $academies,
        private ?int $academyId,
        private ?WorkRegion $region,
        private ?DeliveryMode $mode,
    ) {}

    public static function from(Request $request, ?FiscalYearRecord $year): self
    {
        $academies = $year === null ? new Collection : $year->academies()->get()->toBase();

        return new self(
            $academies,
            $academies->firstWhere('id', $request->integer('akademi'))?->id,
            WorkRegion::tryFrom($request->string('wilayah')->toString()),
            DeliveryMode::tryFrom($request->string('mode')->toString()),
        );
    }

    /**
     * Isi alamat halaman; hanya penyaring yang dipakai.
     *
     * @return array<string, int|string>
     */
    public function query(): array
    {
        return array_filter(['akademi' => $this->academyId, 'wilayah' => $this->region?->value, 'mode' => $this->mode?->value]);
    }

    /**
     * Akademi yang tampil pada rincian.
     *
     * @return Collection<int, AcademyRecord>
     */
    public function shownAcademies(): Collection
    {
        return $this->academyId === null ? $this->academies : $this->academies->where('id', $this->academyId);
    }

    /**
     * @param  Collection<int, TrainingRecord>  $trainings
     * @return Collection<int, TrainingRecord>
     */
    public function apply(Collection $trainings): Collection
    {
        return $trainings->filter(fn (TrainingRecord $training): bool => ($this->academyId === null || $training->academy_id === $this->academyId)
            && ($this->region === null || $training->execution->region === $this->region)
            && ($this->mode === null || $training->execution->delivery_mode === $this->mode))->values();
    }
}
