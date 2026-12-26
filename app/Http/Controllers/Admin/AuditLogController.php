<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\AuditEventType;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Riwayat aktivitas, hanya baca. Alamat IP dan perangkat tetap di database untuk investigasi.
 */
final class AuditLogController extends Controller
{
    public function __invoke(Request $request): View
    {
        $from = $this->date($request->string('dari')->toString());
        $until = $this->date($request->string('sampai')->toString());
        $type = AuditEventType::tryFrom($request->string('aksi')->toString());
        $filters = array_filter(['dari' => $from?->format('Y-m-d'), 'sampai' => $until?->format('Y-m-d'), 'aksi' => $type?->value]);

        return view('audit-logs.index', [
            'logs' => AuditLog::query()
                ->with('actor:id,name')
                ->when($from !== null, fn ($query) => $query->where('occurred_at', '>=', $from))
                ->when($until !== null, fn ($query) => $query->where('occurred_at', '<', $until?->addDay()))
                ->when($type !== null, fn ($query) => $query->where('event_type', $type))
                ->orderByDesc('occurred_at')
                ->orderByDesc('id')
                ->paginate(50)
                ->appends($filters),
            'filters' => $filters,
            'types' => AuditEventType::cases(),
        ]);
    }

    private function date(string $value): ?CarbonImmutable
    {
        return CarbonImmutable::hasFormat($value, 'Y-m-d') ? new CarbonImmutable($value) : null;
    }
}
