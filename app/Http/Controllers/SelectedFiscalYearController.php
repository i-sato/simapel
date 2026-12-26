<?php

namespace App\Http\Controllers;

use App\Http\Support\SelectedFiscalYear;
use App\Models\FiscalYearRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class SelectedFiscalYearController extends Controller
{
    public function __invoke(Request $request, SelectedFiscalYear $selected): RedirectResponse
    {
        $selected->select(FiscalYearRecord::query()->findOrFail($request->integer('fiscal_year_id')));

        return back();
    }
}
