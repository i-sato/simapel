<?php

namespace App\Http\Controllers;

use App\Application\Execution\UpdateFacilitationLetter;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\SecureLink;
use App\Models\ExecutionRecord;
use App\Models\FacilitationLetterRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class FacilitationLetterController extends Controller
{
    public function update(Request $request, ExecutionRecord $execution, FacilitationLetterRecord $letter, UpdateFacilitationLetter $update): RedirectResponse
    {
        $data = $request->validate([
            'letter_status' => ['required', Rule::enum(LetterStatus::class)],
            'creator_id' => ['nullable', 'integer'],
            'letter_url' => ['nullable', 'string', 'max:'.SecureLink::MAX_LENGTH],
        ], [], ['letter_status' => 'status', 'creator_id' => 'pembuat SPF', 'letter_url' => 'tautan surat']);

        $update->handle(
            (int) $request->user()?->getAuthIdentifier(),
            $execution->id,
            $letter->partner_id,
            LetterStatus::from($data['letter_status']),
            isset($data['creator_id']) ? (int) $data['creator_id'] : null,
            $data['letter_url'] ?? null,
        );

        return redirect()->route('executions.show', array_filter([$execution->id, 'pelatihan' => $request->integer('training_id')]))->with('success', 'SPF disimpan.');
    }
}
