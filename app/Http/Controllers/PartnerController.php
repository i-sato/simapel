<?php

namespace App\Http\Controllers;

use App\Application\Partner\SavePartner;
use App\Domain\Partner\Partner;
use App\Domain\Shared\WorkRegion;
use App\Http\Support\SelectedFiscalYear;
use App\Models\PartnerRecord;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class PartnerController extends Controller
{
    public function index(Request $request, SelectedFiscalYear $selected): View
    {
        $year = $selected->current();
        $search = trim($request->string('q')->toString());
        $region = WorkRegion::tryFrom($request->string('wilayah')->toString());

        $partners = PartnerRecord::query()
            ->withCount(['letters as execution_count' => fn (Builder $letters) => $letters->whereRelation('execution', 'fiscal_year_id', $year?->id)])
            ->when($search !== '', fn ($query) => $query->where('normalized_name', 'like', '%'.Partner::normalize($search).'%'))
            ->when($region !== null, fn ($query) => $query->where('region', $region))
            ->orderBy('name')
            ->paginate(25)
            ->appends(array_filter(['q' => $search, 'wilayah' => $region?->value]));

        return view('partners.index', [
            'partners' => $partners,
            'year' => $year,
            'regions' => WorkRegion::cases(),
            'search' => $search,
            'region' => $region,
            'editing' => PartnerRecord::query()->find($request->integer('ubah')),
            'adding' => $request->boolean('tambah'),
        ]);
    }

    public function store(Request $request, SavePartner $save): RedirectResponse
    {
        $data = $this->validated($request);
        $save->handle((int) $request->user()?->getAuthIdentifier(), null, $data['partner_name'], $data['work_region']);

        return redirect()->route('partners.index')->with('success', 'Mitra didaftarkan.');
    }

    public function update(Request $request, PartnerRecord $partner, SavePartner $save): RedirectResponse
    {
        $data = $this->validated($request);
        $save->handle((int) $request->user()?->getAuthIdentifier(), $partner->id, $data['partner_name'], $data['work_region']);

        return redirect()->route('partners.index')->with('success', 'Mitra diperbarui.');
    }

    /**
     * @return array{partner_name: string, work_region: string}
     */
    private function validated(Request $request): array
    {
        /** @var array{partner_name: string, work_region: string} $data */
        $data = $request->validate([
            'partner_name' => ['required', 'string', 'max:'.Partner::MAX_NAME],
            'work_region' => ['required', Rule::enum(WorkRegion::class)],
        ], [], ['partner_name' => 'nama mitra', 'work_region' => 'wilayah']);

        return $data;
    }
}
