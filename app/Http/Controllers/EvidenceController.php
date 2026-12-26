<?php

namespace App\Http\Controllers;

use App\Application\Accountability\EvidenceInput;
use App\Application\Accountability\ManageEvidence;
use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceName;
use App\Domain\Accountability\EvidenceScope;
use App\Domain\Execution\SecureLink;
use App\Models\EvidenceRecord;
use App\Models\ExecutionRecord;
use DateTimeImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Bukti pertanggungjawaban pada halaman detail pelaksanaan.
 */
final class EvidenceController extends Controller
{
    public function __construct(private readonly ManageEvidence $manage) {}

    public function store(Request $request, ExecutionRecord $execution): RedirectResponse
    {
        $request->validate(['scope' => ['required', Rule::enum(EvidenceScope::class)], 'kind' => ['required']], [], ['scope' => 'berlaku untuk', 'kind' => 'jenis']);
        $input = $this->input($request);
        $trainingId = $request->input('scope') === EvidenceScope::Training->value ? $request->integer('training_id') : null;
        $this->manage->add($this->actorId($request), $execution->id, $trainingId, $input);

        return $this->backTo($request, $execution->id, "{$input->name} ditambahkan.");
    }

    public function update(Request $request, EvidenceRecord $evidence): RedirectResponse
    {
        $input = $this->input($request);
        $this->manage->describe($this->actorId($request), $evidence->id, $input);

        return $this->backTo($request, $evidence->execution_id, "{$input->name} disimpan.");
    }

    public function waive(Request $request, EvidenceRecord $evidence): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:'.Evidence::MAX_REASON]], [], ['reason' => 'alasan']);
        $this->manage->waive($this->actorId($request), $evidence->id, $data['reason']);

        return $this->backTo($request, $evidence->execution_id, "{$evidence->name} ditandai tidak berlaku.");
    }

    public function restore(Request $request, EvidenceRecord $evidence): RedirectResponse
    {
        $this->manage->restore($this->actorId($request), $evidence->id);

        return $this->backTo($request, $evidence->execution_id, "{$evidence->name} diberlakukan kembali.");
    }

    public function destroy(Request $request, EvidenceRecord $evidence): RedirectResponse
    {
        $this->manage->remove($this->actorId($request), $evidence->id);

        return $this->backTo($request, $evidence->execution_id, "{$evidence->name} dihapus.");
    }

    private function input(Request $request): EvidenceInput
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:'.EvidenceName::MAX_LENGTH],
            'kind' => ['nullable', Rule::enum(EvidenceKind::class)],
            'required' => ['nullable', 'boolean'],
            'url' => ['nullable', 'string', 'max:'.SecureLink::MAX_LENGTH],
            'document_date' => ['nullable', 'date_format:Y-m-d'],
        ], [], ['name' => 'nama bukti', 'kind' => 'jenis', 'url' => 'tautan bukti', 'document_date' => 'tanggal dokumen']);

        return new EvidenceInput(
            name: $data['name'],
            kind: isset($data['kind']) ? EvidenceKind::from($data['kind']) : EvidenceKind::Other,
            required: $request->boolean('required'),
            url: $data['url'] ?? null,
            documentDate: isset($data['document_date']) ? new DateTimeImmutable($data['document_date']) : null,
        );
    }

    private function actorId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }

    /**
     * Pelatihan yang sedang dilihat tetap terpilih setelah penyimpanan.
     */
    private function backTo(Request $request, int $executionId, string $message): RedirectResponse
    {
        return redirect()->route('executions.show', array_filter([$executionId, 'pelatihan' => $request->integer('training_id')]))->with('success', $message);
    }
}
