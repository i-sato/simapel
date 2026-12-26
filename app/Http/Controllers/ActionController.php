<?php

namespace App\Http\Controllers;

use App\Http\Support\MonitoredYear;
use Illuminate\View\View;

/**
 * Isi panel Perlu tindakan, dimuat saat lonceng dibuka.
 */
final class ActionController extends Controller
{
    public function __invoke(MonitoredYear $monitored): View
    {
        return view('partials.action-groups', ['actions' => $monitored->actions(), 'executions' => $monitored->executions(), 'year' => $monitored->year()]);
    }
}
