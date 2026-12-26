<?php

namespace App\Http\Controllers;

use App\Domain\Shared\DateRange;
use App\Http\Support\OverlappingExecutions;
use App\Models\ExecutionRecord;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Data jadwal untuk formulir pelaksanaan: angka pada kalender dan daftar irisan.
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
