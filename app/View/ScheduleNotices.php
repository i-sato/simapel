<?php

namespace App\View;

use App\Domain\FiscalYear\FiscalYear;
use App\Models\ExecutionRecord;

/**
 * Pemberitahuan tanggal pada pelaksanaan. Tidak menghalangi penyimpanan (B23, B34).
 */
final class ScheduleNotices
{
    /**
     * @return list<string>
     */
    public static function for(ExecutionRecord $execution): array
    {
        $notices = [];
        $period = $execution->period();
        $closing = FiscalYear::closingDateOf($execution->fiscalYear->year);
        $pastClosing = $period !== null && $period->end > $closing;

        foreach ($execution->trainings->whereNull('cancelled_at') as $training) {
            $dates = $training->dates();

            if ($dates !== null && $period !== null && ! $period->covers($dates)) {
                $notices[] = sprintf('Tanggal pelaksanaan %s berada di luar tanggal periode, %s.', $training->title(), PeriodText::of($period));
            }

            $pastClosing = $pastClosing || ($dates !== null && $dates->end > $closing);
        }

        if ($pastClosing) {
            $notices[] = sprintf('Tanggal selesai melewati 15 Desember, batas tutup buku %s.', $execution->fiscalYear->label());
        }

        return $notices;
    }
}
