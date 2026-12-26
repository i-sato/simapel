<?php

namespace App\Http\Controllers;

use App\Domain\Monitoring\TimelineScale;
use App\Http\Support\MonitoredYear;
use App\Http\Support\TimelineChoice;
use App\Http\Support\TrainingFilter;
use App\View\ScheduleCounts;
use App\View\TimelineGroup;
use App\View\TimelineRow;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Kalender pelaksanaan: linimasa minggu atau bulan, dan daftar.
 */
final class CalendarController extends Controller
{
    private const LIST_VIEW = 'daftar';

    public function __invoke(Request $request, MonitoredYear $monitored): View
    {
        $year = $monitored->year();

        if ($year === null) {
            return view('calendar.index', ['year' => null, 'monitored' => $monitored]);
        }

        $view = $request->string('tampilan')->toString();
        $filter = TrainingFilter::from($request, $year);
        $window = TimelineChoice::window($year, TimelineScale::tryFrom($view), $request->string('tanggal')->toString(), TimelineScale::Month);
        $trainings = $filter->apply($monitored->trainings());

        return view('calendar.index', [
            'year' => $year,
            'monitored' => $monitored,
            'filter' => $filter,
            'window' => $window,
            'view' => $view === self::LIST_VIEW ? self::LIST_VIEW : $window->scale->value,
            'views' => [TimelineScale::Week->value => 'Minggu', TimelineScale::Month->value => 'Bulan', self::LIST_VIEW => 'Daftar'],
            'groups' => TimelineGroup::build(TimelineRow::build($trainings, $window, withRegistration: true)),
            'counts' => ScheduleCounts::perDay($trainings, $year),
            'selected' => $trainings->firstWhere('id', $request->integer('pelatihan')),
        ]);
    }
}
