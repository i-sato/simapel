<?php

namespace App\Http\Support;

use App\Domain\Shared\DateRange;
use App\Domain\Shared\NameKey;
use App\Models\ExecutionRecord;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;

/**
 * Pelaksanaan yang beririsan dengan isian formulir, dipisah menurut lokasi.
 */
final readonly class OverlappingExecutions
{
    /**
     * @param  Collection<int, ExecutionRecord>  $sameLocation
     * @param  Collection<int, ExecutionRecord>  $elsewhere
     */
    private function __construct(public Collection $sameLocation, public Collection $elsewhere) {}

    /**
     * Tanggal yang kosong, rusak, atau terbalik menghasilkan daftar kosong.
     */
    public static function find(?string $location, ?string $start, ?string $end, ?int $exceptId): self
    {
        $period = self::period($start, $end);

        if ($period === null) {
            return new self(new Collection, new Collection);
        }

        $key = NameKey::of((string) $location);
        $executions = ExecutionRecord::query()
            ->scheduledWithin($period)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->with(['trainings.academy', 'letters.partner'])
            ->orderBy('starts_on')
            ->orderBy('location')
            ->get();
        $isSame = fn (ExecutionRecord $execution): bool => $key !== '' && NameKey::of($execution->location) === $key;

        return new self($executions->filter($isSame), $executions->reject($isSame));
    }

    private static function period(?string $start, ?string $end): ?DateRange
    {
        if (! CarbonImmutable::hasFormat((string) $start, 'Y-m-d') || ! CarbonImmutable::hasFormat((string) $end, 'Y-m-d')) {
            return null;
        }

        $from = new CarbonImmutable($start);
        $until = new CarbonImmutable($end);

        return $until < $from ? null : new DateRange($from, $until);
    }
}
