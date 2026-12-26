<?php

namespace Tests\Unit\Domain\Monitoring;

use App\Domain\FiscalYear\FiscalYear;
use App\Domain\Monitoring\TimelineScale;
use App\Domain\Monitoring\TimelineWindow;
use App\Domain\Monitoring\WorkingDays;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class TimelineTest extends TestCase
{
    private function range(string $start, string $end): DateRange
    {
        return new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end));
    }

    private function text(DateRange $range): string
    {
        return $range->start->format('Y-m-d').' '.$range->end->format('Y-m-d');
    }

    public function test_working_days_skip_the_weekend(): void
    {
        $monday = new DateTimeImmutable('2026-05-04');

        $this->assertSame(3, WorkingDays::until(new DateTimeImmutable('2026-04-29'), $monday));
        $this->assertSame(1, WorkingDays::until(new DateTimeImmutable('2026-05-01 17:00'), $monday));
        $this->assertSame(0, WorkingDays::until(new DateTimeImmutable('2026-05-01'), new DateTimeImmutable('2026-05-03')));
        $this->assertSame(0, WorkingDays::until($monday, $monday));
    }

    public function test_week_runs_from_monday_to_sunday(): void
    {
        foreach (['2026-05-04', '2026-05-10'] as $anchor) {
            $window = new TimelineWindow(TimelineScale::Week, new DateTimeImmutable($anchor));

            $this->assertSame('2026-05-04 2026-05-10', $this->text($window->range));
            $this->assertCount(7, $window->columns());
            $this->assertSame('2026-05-05 2026-05-05', $this->text($window->columns()[1]));
            $this->assertSame('2026-05-11 2026-05-17', $this->text($window->next()->range));
            $this->assertSame('2026-04-27 2026-05-03', $this->text($window->previous()->range));
        }
    }

    public function test_month_shows_seven_whole_weeks_around_the_anchor(): void
    {
        $window = new TimelineWindow(TimelineScale::Month, new DateTimeImmutable('2026-05-04'));

        $this->assertSame('2026-04-13 2026-05-31', $this->text($window->range));
        $this->assertSame('2026-05-04 2026-05-10', $this->text($window->columns()[3]));
        $this->assertSame('2026-05-11 2026-06-28', $this->text($window->next()->range));
        $this->assertSame('2026-03-16 2026-05-03', $this->text($window->previous()->range));
    }

    public function test_span_is_clipped_to_the_window_and_marks_continuation(): void
    {
        $window = new TimelineWindow(TimelineScale::Week, new DateTimeImmutable('2026-05-04'));
        $inside = $window->spanOf($this->range('2026-05-04', '2026-05-07'));
        $across = $window->spanOf($this->range('2026-04-27', '2026-05-27'));

        $this->assertNotNull($inside);
        $this->assertSame([1, 4, 4, false, false], [$inside->firstDay, $inside->lastDay, $inside->dayCount(), $inside->startsBefore, $inside->endsAfter]);
        $this->assertNotNull($across);
        $this->assertSame([1, 7, true, true], [$across->firstDay, $across->lastDay, $across->startsBefore, $across->endsAfter]);
        $this->assertNull($window->spanOf($this->range('2026-05-11', '2026-05-12')));
    }

    public function test_closing_reminder_starts_on_the_first_of_december(): void
    {
        $this->assertFalse(FiscalYear::isClosingReminderDue(2026, new DateTimeImmutable('2026-11-30')));
        $this->assertTrue(FiscalYear::isClosingReminderDue(2026, new DateTimeImmutable('2026-12-01')));
        $this->assertTrue(FiscalYear::isClosingReminderDue(2026, new DateTimeImmutable('2027-02-01')));
    }
}
