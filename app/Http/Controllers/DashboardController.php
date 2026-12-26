<?php

namespace App\Http\Controllers;

use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingStatus;
use App\Domain\FiscalYear\FiscalYear;
use App\Http\Support\MonitoredYear;
use App\Http\Support\SelectedFiscalYear;
use App\Http\Support\TimelineChoice;
use App\Http\Support\TrainingFilter;
use App\Http\Support\TrainingSummary;
use App\Models\AcademyRecord;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\PartnerRecord;
use App\Models\PerformanceIndicatorRecord;
use App\Models\ThemeRecord;
use App\Models\TrainingRecord;
use App\Models\User;
use App\View\ScheduleCounts;
use App\View\TimelineGroup;
use App\View\TimelineRow;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Dasbor: tindakan teratas, linimasa, pelatihan yang berjalan, capaian PK, dan rekap hasil.
 */
final class DashboardController extends Controller
{
    public function __invoke(Request $request, SelectedFiscalYear $selected, MonitoredYear $monitored): View
    {
        $year = $monitored->year();
        $thisYear = $selected->all()->firstWhere('year', CarbonImmutable::now()->year);
        $canManage = $request->user()?->can('manage-organization') === true;

        return view('dashboard.index', [
            'year' => $year,
            'monitored' => $monitored,
            'canManage' => $canManage,
            'inactiveYear' => $canManage && $thisYear?->isActive() === false ? $thisYear : null,
            'steps' => $canManage ? $this->setupSteps($request) : [],
            'indicators' => $year === null ? collect() : PerformanceIndicatorRecord::query()->where('fiscal_year_id', $year->id)->with('academy')->orderBy('id')->get(),
            ...($year === null || $monitored->executions()->isEmpty() ? ['window' => null] : $this->monitoring($request, $year, $monitored, $canManage)),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function monitoring(Request $request, FiscalYearRecord $year, MonitoredYear $monitored, bool $canManage): array
    {
        $today = CarbonImmutable::today();
        $filter = TrainingFilter::from($request, $year);
        $window = TimelineChoice::fromKey($year, $request->string('rentang')->toString());
        $trainings = $filter->apply($monitored->trainings());
        $active = $trainings->whereNull('cancelled_at');
        $summary = new TrainingSummary($trainings);

        return [
            'window' => $window,
            'actions' => $canManage ? $monitored->actions() : null,
            'filter' => $filter,
            'incomplete' => $canManage && FiscalYear::isClosingReminderDue($year->year, $today) ? $this->incomplete($monitored) : collect(),
            'closingDate' => CarbonImmutable::instance(FiscalYear::closingDateOf($year->year)),
            'groups' => TimelineGroup::build(TimelineRow::build($trainings, $window, withRegistration: false)),
            'counts' => ScheduleCounts::perDay($trainings, $year),
            'registrations' => $this->registrations($active, $today),
            'ongoing' => $summary->having(TrainingStatus::Ongoing)->sortBy([['starts_on', 'desc'], ['id', 'asc']]),
            'summary' => $summary,
            'opened' => $monitored->trainings()->firstWhere('id', $request->integer('pertanggungjawaban')),
        ];
    }

    /**
     * Pelatihan yang pendaftarannya dibuka hari ini, dari yang paling dekat tutup.
     *
     * @param  Collection<int, TrainingRecord>  $trainings
     * @return Collection<int, array{training: TrainingRecord, closesOn: CarbonImmutable}>
     */
    private function registrations(Collection $trainings, CarbonImmutable $today): Collection
    {
        $open = [];

        foreach ($trainings as $training) {
            $closesOn = $training->waves->filter(fn ($wave): bool => Training::isRegistrationOpen($today, [$wave->period()]))->max('closes_on');

            if ($closesOn instanceof CarbonImmutable) {
                $open[] = ['training' => $training, 'closesOn' => $closesOn];
            }
        }

        return collect($open)->sortBy(fn (array $row): int => $row['closesOn']->getTimestamp())->values();
    }

    /**
     * Pelatihan yang buktinya belum lengkap menjelang tutup buku. Tidak mengikuti penyaring.
     *
     * @return Collection<int, TrainingRecord>
     */
    private function incomplete(MonitoredYear $monitored): Collection
    {
        return $monitored->trainings()->whereNull('cancelled_at')->reject(fn (TrainingRecord $training): bool => $training->completeness()->isComplete())->values()->toBase();
    }

    /**
     * @return list<array{url: string, label: string, note: string, done: bool}> Kosong bila semuanya sudah dikerjakan
     */
    private function setupSteps(Request $request): array
    {
        $steps = [
            ['url' => route('fiscal-years.index'), 'label' => 'Siapkan tahun anggaran dan akademi', 'note' => 'Pilihan akademi mengikuti tahun anggarannya.', 'done' => AcademyRecord::query()->exists()],
            ['url' => route('themes.index'), 'label' => 'Tambah tema pelatihan', 'note' => 'Tema dipilih dari daftar saat menyusun pelatihan.', 'done' => ThemeRecord::query()->exists()],
            ['url' => route('partners.index'), 'label' => 'Tambah mitra', 'note' => 'Diperlukan sebagai penerima SPF.', 'done' => PartnerRecord::query()->exists()],
            ['url' => route('employees.index'), 'label' => 'Tambah pegawai untuk panitia', 'note' => 'Pegawai dipilih saat menyusun panitia.', 'done' => User::query()->whereKeyNot($request->user()?->getAuthIdentifier())->exists()],
            ['url' => route('executions.create'), 'label' => 'Tambah pelaksanaan', 'note' => 'Buat periode dan lokasi beserta daftar pelatihan di dalamnya.', 'done' => ExecutionRecord::query()->exists()],
        ];

        return array_all($steps, fn (array $step): bool => $step['done']) ? [] : $steps;
    }
}
