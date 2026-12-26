<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Monitoring;

use App\Domain\Monitoring\OverlapGroups;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class OverlapGroupsTest extends TestCase
{
    /**
     * @return array{location: string, period: DateRange|null}
     */
    private function execution(string $location, ?string $start, ?string $end = null): array
    {
        return ['location' => $location, 'period' => $start === null ? null : new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end ?? $start))];
    }

    public function test_same_place_with_overlapping_days_forms_one_group(): void
    {
        $this->assertSame([[0, 2], [1], [3]], OverlapGroups::of([
            $this->execution('Kab. Cilacap', '2026-05-04', '2026-05-08'),
            $this->execution('Kab. Jepara', '2026-05-04', '2026-05-08'),
            $this->execution('KAB CILACAP', '2026-05-08', '2026-05-10'),
            $this->execution('Kab. Cilacap', '2026-05-11', '2026-05-12'),
        ]));
    }

    public function test_a_bridging_period_merges_groups_that_were_apart(): void
    {
        $this->assertSame([[0, 1, 2]], OverlapGroups::of([
            $this->execution('Kab. Cilacap', '2026-05-04', '2026-05-05'),
            $this->execution('Kab. Cilacap', '2026-05-07', '2026-05-08'),
            $this->execution('Kab. Cilacap', '2026-05-05', '2026-05-07'),
        ]));
    }

    public function test_executions_without_a_period_stay_alone(): void
    {
        $this->assertSame([[0], [1]], OverlapGroups::of([$this->execution('Kab. Cilacap', null), $this->execution('Kab. Cilacap', null)]));
        $this->assertSame([], OverlapGroups::of([]));
    }
}
