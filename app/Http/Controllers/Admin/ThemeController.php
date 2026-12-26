<?php

namespace App\Http\Controllers\Admin;

use App\Application\Theme\ManageThemes;
use App\Domain\Theme\Theme;
use App\Http\Controllers\Controller;
use App\Http\Support\ThemeOptions;
use App\Models\ThemeRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ThemeController extends Controller
{
    public function __construct(private readonly ManageThemes $manage) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        return view('themes.index', [
            'themes' => ThemeRecord::query()
                ->withCount('trainings')
                ->when($search !== '', fn ($query) => $query->whereLike('name', '%'.addcslashes($search, '%_\\').'%'))
                ->orderBy('name')
                ->paginate(25)
                ->appends(array_filter(['q' => $search])),
            'search' => $search,
            'adding' => $request->boolean('tambah'),
            'editing' => ThemeRecord::query()->find($request->integer('ubah')),
        ]);
    }

    /**
     * Tema aktif terbaru untuk formulir pelaksanaan yang sudah terbuka.
     */
    public function options(): JsonResponse
    {
        return response()->json(ThemeOptions::including([])->map(fn (string $name, int $id): array => ['id' => $id, 'name' => $name])->values());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->manage->add($this->actorId($request), $this->name($request));

        return redirect()->route('themes.index')->with('success', 'Tema ditambahkan.');
    }

    public function update(Request $request, ThemeRecord $theme): RedirectResponse
    {
        $this->manage->rename($this->actorId($request), $theme->id, $this->name($request));

        return redirect()->route('themes.index')->with('success', 'Tema diperbarui.');
    }

    public function activate(Request $request, ThemeRecord $theme): RedirectResponse
    {
        $this->manage->setActive($this->actorId($request), $theme->id, true);

        return back()->with('success', "Tema {$theme->name} diaktifkan.");
    }

    public function deactivate(Request $request, ThemeRecord $theme): RedirectResponse
    {
        $this->manage->setActive($this->actorId($request), $theme->id, false);

        return back()->with('success', "Tema {$theme->name} dinonaktifkan.");
    }

    private function name(Request $request): string
    {
        $request->validate(['theme_name' => ['required', 'string', 'max:'.Theme::MAX_NAME]], [], ['theme_name' => 'nama tema']);

        return $request->string('theme_name')->toString();
    }

    private function actorId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }
}
