<?php

namespace App\Http\Support;

use App\Domain\Performance\IndicatorUnit;
use App\Domain\Shared\Percentage;
use App\Models\FiscalYearRecord;
use App\Models\TrainingResultRecord;
use App\View\NumberText;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Pembanding realisasi PK dari hasil peserta. Hanya informasi; realisasi tetap diisi manual (B13).
 */
final class RecordedPassing
{
    private const ALL_ACADEMIES = '';

    /**
     * Teks pembanding per akademi (kunci '' berarti semua) dan per satuan.
     *
     * @return array<int|string, array<string, string>>
     */
    public static function texts(FiscalYearRecord $year): array
    {
        $results = TrainingResultRecord::query()
            ->with('training:id,academy_id,theme_id')
            ->whereNotNull('passed_total')
            ->whereHas('training', fn (Builder $training) => $training
                ->whereNull('cancelled_at')
                ->whereHas('execution', fn (Builder $execution) => $execution->where('fiscal_year_id', $year->id)))
            ->get();

        $texts = [self::ALL_ACADEMIES => self::describe($results)];

        foreach ($year->academies()->pluck('id') as $academyId) {
            $texts[$academyId] = self::describe($results->where('training.academy_id', $academyId));
        }

        return $texts;
    }

    /**
     * Persentase gabungan dihitung dari jumlah seluruh peserta, bukan rata-rata tiap pelatihan.
     *
     * @param  Collection<int, TrainingResultRecord>  $results
     * @return array<string, string>
     */
    private static function describe(Collection $results): array
    {
        $measurable = $results->whereNotNull('onboarded_total');
        $rate = Percentage::of((int) $measurable->sum('passed_total'), (int) $measurable->sum('onboarded_total'));

        return [
            IndicatorUnit::People->value => $results->isEmpty()
                ? 'Belum ada jumlah lulus yang tercatat di SIMAPEL.'
                : sprintf('Jumlah lulus tercatat di SIMAPEL: %s orang dari %d pelatihan', NumberText::count((int) $results->sum('passed_total')), $results->count()),
            IndicatorUnit::Percent->value => $rate === null
                ? 'Belum ada persentase lulus yang tercatat di SIMAPEL.'
                : sprintf('Persentase lulus tercatat di SIMAPEL: %s dari %d pelatihan', NumberText::percent($rate), $measurable->count()),
        ];
    }
}
