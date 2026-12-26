<?php

namespace App\View\Composers;

use App\Domain\Identity\Role;
use App\Http\Support\MonitoredYear;
use App\Http\Support\SelectedFiscalYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Menu sidebar, pemilih tahun anggaran, dan jumlah tindakan pada lonceng. Item hanya tampil untuk peran yang diizinkan; otorisasi
 * sesungguhnya tetap ditegakkan di route/policy, bukan oleh menu.
 */
final readonly class NavigationComposer
{
    public function __construct(private Request $request, private SelectedFiscalYear $selected, private MonitoredYear $monitored) {}

    public function compose(View $view): void
    {
        $user = $this->request->user();
        $role = $user instanceof User ? $user->role : null;

        // Halaman yang sudah memuat data tahun ini meneruskannya, agar tidak dibaca dua kali.
        $loaded = $view->getData()['monitored'] ?? null;
        $monitored = $loaded instanceof MonitoredYear ? $loaded : $this->monitored;
        $canAct = $user instanceof User && $user->can('manage-organization');

        $view->with([
            'navigation' => $this->sectionsFor($role),
            'fiscalYears' => $this->selected->all(),
            'selectedFiscalYear' => $this->selected->current(),
            'actionCount' => $canAct ? $monitored->actions()->count() : null,
        ]);
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, url: string, icon: string, active: bool}>}>
     */
    private function sectionsFor(?Role $role): array
    {
        $sections = [];

        foreach ($this->definition() as $label => $items) {
            $visible = [];

            foreach ($items as $item) {
                if ($item['roles'] !== null && ! in_array($role, $item['roles'], true)) {
                    continue;
                }

                $visible[] = [
                    'label' => $item['label'],
                    'url' => route($item['route']),
                    'icon' => $item['icon'],
                    'active' => $this->request->routeIs(...(array) $item['pattern']),
                ];
            }

            if ($visible !== []) {
                $sections[] = ['label' => $label, 'items' => $visible];
            }
        }

        return $sections;
    }

    /**
     * Daftar menu per bagian. `roles` null berarti tampil untuk semua peran.
     *
     * @return array<string, list<array{label: string, route: string, icon: string, pattern: string|list<string>, roles: list<Role>|null}>>
     */
    private function definition(): array
    {
        return [
            'Kerja harian' => [
                ['label' => 'Dasbor', 'route' => 'dashboard', 'icon' => 'dashboard', 'pattern' => 'dashboard', 'roles' => null],
                ['label' => 'Kalender pelaksanaan', 'route' => 'calendar.index', 'icon' => 'calendar-month', 'pattern' => 'calendar.*', 'roles' => null],
                ['label' => 'Pelatihan', 'route' => 'trainings.index', 'icon' => 'school', 'pattern' => ['trainings.*', 'executions.*'], 'roles' => null],
            ],
            'Capaian' => [
                ['label' => 'Hasil peserta', 'route' => 'results.index', 'icon' => 'fact-check', 'pattern' => 'results.*', 'roles' => null],
                ['label' => 'Target PK', 'route' => 'performance-indicators.index', 'icon' => 'track-changes', 'pattern' => 'performance-indicators.*', 'roles' => null],
            ],
            'Data' => [
                ['label' => 'Mitra dan lokasi', 'route' => 'partners.index', 'icon' => 'location-city', 'pattern' => 'partners.*', 'roles' => null],
                ['label' => 'Tema pelatihan', 'route' => 'themes.index', 'icon' => 'list-bulleted', 'pattern' => 'themes.*', 'roles' => [Role::SuperAdmin]],
                ['label' => 'Pegawai', 'route' => 'employees.index', 'icon' => 'badge', 'pattern' => 'employees.*', 'roles' => [Role::SuperAdmin]],
            ],
        ];
    }
}
