<?php

namespace App\View;

use App\Domain\Monitoring\TimelineScale;
use App\Domain\Monitoring\TimelineSpan;
use App\Domain\Monitoring\TimelineWindow;
use App\Models\TrainingRecord;

/**
 * Satu batang linimasa. Teksnya ditulis di dalam batang bila muat, bila tidak di sisi yang lebih lapang.
 */
final readonly class TimelineBar
{
    /** Perkiraan lebar dalam piksel pada layar 1280px, hanya untuk memilih letak teks. */
    private const CHARACTER_WIDTH = 7;

    private const PADDING = 32;

    private const COLUMN_WIDTH = 100;

    public string $placement;

    /**
     * @param  TrainingRecord|null  $training  Null untuk masa pendaftaran
     */
    public function __construct(public string $label, public TimelineSpan $span, TimelineScale $scale, public ?TrainingRecord $training = null)
    {
        $dayWidth = self::COLUMN_WIDTH / $scale->daysPerColumn();
        $needed = mb_strlen($label) * self::CHARACTER_WIDTH + self::PADDING;
        $before = $span->firstDay - 1;
        $after = TimelineWindow::COLUMNS * $scale->daysPerColumn() - $span->lastDay;

        $this->placement = match (true) {
            $training !== null && ($span->dayCount() * $dayWidth >= $needed || $span->dayCount() >= max($before, $after)) => 'inside',
            $after * $dayWidth >= $needed || $after >= $before => 'after',
            default => 'before',
        };
    }
}
