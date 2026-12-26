<?php

namespace App\Http\Controllers;

use App\Application\Execution\OpenParticipantList;
use App\Application\Execution\UpdateTrainingLink;
use App\Domain\Execution\SecureLink;
use App\Domain\Execution\TrainingLink;
use App\Models\ExecutionRecord;
use App\Models\TrainingRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Tautan silabus dan daftar peserta pada halaman detail.
 */
final class TrainingLinkController extends Controller
{
    public function update(Request $request, ExecutionRecord $execution, TrainingRecord $training, TrainingLink $link, UpdateTrainingLink $update): RedirectResponse
    {
        $data = $request->validate(['url' => ['nullable', 'string', 'max:'.SecureLink::MAX_LENGTH]], [], ['url' => 'tautan']);
        $update->handle((int) $request->user()?->getAuthIdentifier(), $execution->id, $training->id, $link, $data['url'] ?? null);

        return redirect()->route('executions.show', [$execution, 'pelatihan' => $training->id])->with('success', "Tautan {$link->label()} disimpan.");
    }

    public function openParticipantList(Request $request, ExecutionRecord $execution, TrainingRecord $training, OpenParticipantList $open): RedirectResponse
    {
        $url = $open->handle((int) $request->user()?->getAuthIdentifier(), $execution->id, $training->id);

        return $url === null
            ? redirect()->route('executions.show', [$execution, 'pelatihan' => $training->id])->with('warning', 'Tautan daftar peserta belum diisi.')
            : redirect()->away($url);
    }
}
