<?php

namespace App\Http\Controllers;

use App\Http\Support\SelectedFiscalYear;
use App\Models\AcademyRecord;
use App\Models\ExecutionRecord;
use App\Models\PartnerRecord;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(Request $request, SelectedFiscalYear $selected): View
    {
        /** @var User $user */
        $user = $request->user();
        $thisYear = $selected->all()->firstWhere('year', CarbonImmutable::now()->year);

        return view('dashboard.index', [
            'user' => $user,
            'inactiveYear' => $thisYear?->isActive() === false ? $thisYear : null,
            'hasAcademies' => AcademyRecord::query()->exists(),
            'hasPartners' => PartnerRecord::query()->exists(),
            'hasEmployees' => User::query()->whereKeyNot($user->id)->exists(),
            'hasExecutions' => ExecutionRecord::query()->exists(),
        ]);
    }
}
