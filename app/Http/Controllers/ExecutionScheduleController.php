<?php

namespace App\Http\Controllers;

use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Shared\DateRange;
use App\Http\Support\OverlappingExecutions;
use App\Models\ExecutionRecord;
use App\Models\TrainingRecord;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Data untuk formulir pelaksanaan: angka pada kalender, daftar irisan, dan batch berikutnya.
 */
final class ExecutionScheduleController extends Controller
{
    /**
     * Jumlah pelaksanaan per hari pada dua bulan mulai dari `bulan` (Y-m).
     */
    public function dayCounts(Request $request): JsonResponse
    {
        $data = $request->validate(['bulan' => ['required', 'date_format:Y-m'], 'kecuali' => ['nullable', 'integer']]);
        $first = new CarbonImmutable($data['bulan'].'-01');
        $window = new DateRange($first, $first->addMonth()->endOfMonth());

        $periods = ExecutionRecord::query()
            ->scheduledWithin($window)
            ->when($data['kecuali'] ?? null, fn ($query, $id) => $query->whereKeyNot($id))
            ->get()
            ->map(fn (ExecutionRecord $execution): ?DateRange => $execution->period())
            ->filter();

        return response()->json((object) $window->countPerDay($periods));
    }

    /**
     * Batch berikutnya untuk tema `tema` dan level `level` pada tahun anggaran `tahun`, tanpa menghitung pelatihan `kecuali`.
     */
    public function nextBatch(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tema' => ['required', 'integer'],
            'level' => ['required', Rule::enum(TrainingLevel::class)],
            'tahun' => ['required', 'integer'],
            'kecuali' => ['nullable', 'integer'],
        ]);

        $highest = TrainingRecord::query()
            ->where('theme_id', $data['tema'])
            ->where('level', $data['level'])
            ->whereRelation('execution.fiscalYear', 'year', $data['tahun'])
            ->when($data['kecuali'] ?? null, fn ($query, $id) => $query->whereKeyNot($id))
            ->max('batch');

        return response()->json(['batch' => Training::nextBatch(is_numeric($highest) ? (int) $highest : null)]);
    }

    public function overlaps(Request $request): View
    {
        $exceptId = $request->integer('kecuali') ?: null;

        return view('executions.partials.overlaps', [
            'overlaps' => OverlappingExecutions::find(
                $request->string('location')->toString(),
                $request->string('period_start')->toString(),
                $request->string('period_end')->toString(),
                $exceptId,
            ),
            'placement' => $request->string('placement')->toString(),
            'canJoin' => $exceptId === null,
        ]);
    }
}
