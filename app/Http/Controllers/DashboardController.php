<?php

namespace App\Http\Controllers;

use App\Models\PartnerRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard.index', [
            'user' => $user,
            'hasPartners' => PartnerRecord::query()->exists(),
            'hasEmployees' => User::query()->whereKeyNot($user->id)->exists(),
        ]);
    }
}
