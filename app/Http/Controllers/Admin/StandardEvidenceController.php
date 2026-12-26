<?php

namespace App\Http\Controllers\Admin;

use App\Application\Accountability\ManageStandardEvidence;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceName;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\EvidenceScope;
use App\Domain\Accountability\StandardEvidence;
use App\Http\Controllers\Controller;
use App\Models\StandardEvidenceRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class StandardEvidenceController extends Controller
{
    public function index(Request $request): View
    {
        $standards = StandardEvidenceRecord::query()->orderBy('position')->orderBy('id')->get();

        return view('standard-evidences.index', [
            'standards' => $standards,
            'adding' => $request->boolean('tambah'),
            'editing' => $standards->firstWhere('id', $request->integer('ubah')),
        ]);
    }

    public function store(Request $request, ManageStandardEvidence $manage): RedirectResponse
    {
        $request->validate(['scope' => ['required', Rule::enum(EvidenceScope::class)]], [], ['scope' => 'berlaku untuk']);

        return $this->save($request, $manage, null, EvidenceScope::from((string) $request->input('scope')));
    }

    public function update(Request $request, StandardEvidenceRecord $standardEvidence, ManageStandardEvidence $manage): RedirectResponse
    {
        return $this->save($request, $manage, $standardEvidence->id, $standardEvidence->scope);
    }

    private function save(Request $request, ManageStandardEvidence $manage, ?int $id, EvidenceScope $scope): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:'.EvidenceName::MAX_LENGTH],
            'kind' => ['required', Rule::enum(EvidenceKind::class)],
            'onsite' => ['nullable', Rule::enum(EvidenceRequirement::class)],
            'remote' => ['nullable', Rule::enum(EvidenceRequirement::class)],
            'position' => ['required', 'integer'],
        ], [], ['name' => 'nama bukti', 'kind' => 'jenis', 'onsite' => 'luring', 'remote' => 'daring atau mandiri', 'position' => 'urutan']);

        $manage->save((int) $request->user()?->getAuthIdentifier(), new StandardEvidence(
            $id,
            $data['name'],
            EvidenceKind::from($data['kind']),
            $scope,
            EvidenceRequirement::tryFrom($data['onsite'] ?? ''),
            EvidenceRequirement::tryFrom($data['remote'] ?? ''),
            (int) $data['position'],
        ));

        return redirect()->route('standard-evidences.index')->with('success', 'Bukti standar disimpan.');
    }
}
