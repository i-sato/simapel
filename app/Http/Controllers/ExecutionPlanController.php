<?php

namespace App\Http\Controllers;

use App\Application\Execution\ReviewPlan;
use App\Application\Execution\SaveExecution;
use App\Domain\Execution\Execution;
use App\Models\ExecutionRecord;
use App\Models\TrainingRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Perubahan status rencana dan pembatalan pelatihan dari halaman detail.
 */
final class ExecutionPlanController extends Controller
{
    public function __construct(private readonly ReviewPlan $review) {}

    public function submit(Request $request, ExecutionRecord $execution, SaveExecution $save): RedirectResponse
    {
        $save->submit($this->actorId($request), $execution->id);

        return $this->done($execution, 'Rencana diajukan.');
    }

    public function approve(Request $request, ExecutionRecord $execution): RedirectResponse
    {
        $this->review->approve($this->actorId($request), $execution->id);

        return $this->done($execution, 'Rencana ditetapkan.');
    }

    public function returnForRevision(Request $request, ExecutionRecord $execution): RedirectResponse
    {
        $data = $request->validate(['return_note' => ['required', 'string', 'max:'.Execution::MAX_NOTE]], [], ['return_note' => 'catatan perbaikan']);
        $this->review->returnForRevision($this->actorId($request), $execution->id, $data['return_note']);

        return $this->done($execution, 'Rencana dikembalikan.');
    }

    public function cancelTraining(Request $request, ExecutionRecord $execution, TrainingRecord $training): RedirectResponse
    {
        $this->review->setTrainingCancelled($this->actorId($request), $execution->id, $training->id, true);

        return $this->done($execution, 'Pelatihan dibatalkan.', $training);
    }

    public function restoreTraining(Request $request, ExecutionRecord $execution, TrainingRecord $training): RedirectResponse
    {
        $this->review->setTrainingCancelled($this->actorId($request), $execution->id, $training->id, false);

        return $this->done($execution, 'Pelatihan dipulihkan.', $training);
    }

    private function actorId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }

    private function done(ExecutionRecord $execution, string $message, ?TrainingRecord $training = null): RedirectResponse
    {
        return redirect()->route('executions.show', array_filter([$execution->id, 'pelatihan' => $training?->id]))->with('success', $message);
    }
}
