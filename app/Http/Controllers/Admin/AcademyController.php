<?php

namespace App\Http\Controllers\Admin;

use App\Application\FiscalYear\ManageAcademies;
use App\Domain\FiscalYear\Academy;
use App\Http\Controllers\Controller;
use App\Models\AcademyRecord;
use App\Models\FiscalYearRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class AcademyController extends Controller
{
    public function __construct(private readonly ManageAcademies $manage) {}

    public function store(Request $request, FiscalYearRecord $fiscalYear): RedirectResponse
    {
        $data = $this->validated($request);
        $this->manage->add($this->actorId($request), $fiscalYear->id, $data['code'], $data['name'] ?? null, $data['onboarding_criterion'] ?? null);

        return $this->backTo($fiscalYear->id, 'Akademi ditambahkan.');
    }

    public function update(Request $request, AcademyRecord $academy): RedirectResponse
    {
        $data = $this->validated($request);
        $this->manage->describe($this->actorId($request), $academy->id, $data['code'], $data['name'] ?? null, $data['onboarding_criterion'] ?? null);

        return $this->backTo($academy->fiscal_year_id, 'Akademi diperbarui.');
    }

    public function activate(Request $request, AcademyRecord $academy): RedirectResponse
    {
        $this->manage->setActive($this->actorId($request), $academy->id, true);

        return $this->backTo($academy->fiscal_year_id, $academy->code.' diaktifkan.');
    }

    public function deactivate(Request $request, AcademyRecord $academy): RedirectResponse
    {
        $this->manage->setActive($this->actorId($request), $academy->id, false);

        return $this->backTo($academy->fiscal_year_id, $academy->code.' dinonaktifkan.');
    }

    public function destroy(Request $request, AcademyRecord $academy): RedirectResponse
    {
        $this->manage->remove($this->actorId($request), $academy->id);

        return $this->backTo($academy->fiscal_year_id, $academy->code.' dihapus.');
    }

    /**
     * @return array{code: string, name?: string|null, onboarding_criterion?: string|null}
     */
    private function validated(Request $request): array
    {
        /** @var array{code: string, name?: string|null, onboarding_criterion?: string|null} $data */
        $data = $request->validate([
            'code' => ['required', 'string', 'max:'.Academy::MAX_CODE],
            'name' => ['nullable', 'string', 'max:'.Academy::MAX_NAME],
            'onboarding_criterion' => ['nullable', 'string', 'max:'.Academy::MAX_CRITERION],
        ], [], ['code' => 'singkatan', 'name' => 'nama lengkap', 'onboarding_criterion' => 'kriteria onboarding']);

        return $data;
    }

    private function actorId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }

    private function backTo(int $fiscalYearId, string $message): RedirectResponse
    {
        return redirect()->route('fiscal-years.index', ['ta' => $fiscalYearId])->with('success', $message);
    }
}
