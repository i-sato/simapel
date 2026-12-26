<?php

namespace Tests\Feature\Monitoring;

use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\PlanStatus;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Domain\Shared\WorkRegion;
use App\Models\AcademyRecord;
use App\Models\EvidenceRecord;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\PartnerRecord;
use App\Models\PerformanceIndicatorRecord;
use App\Models\TrainingRecord;
use App\Models\User;
use App\View\TrainingFormRow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Support\Themes;
use Tests\TestCase;

final class MonitoringTest extends TestCase
{
    use RefreshDatabase;

    private const LINK = 'https://contoh.test/berkas';

    private const RESULT = [
        'registered_male' => 40, 'registered_female' => 11, 'accepted_male' => 39, 'accepted_female' => 11,
        'onboarded_male' => 39, 'onboarded_female' => 11, 'passed_male' => 30, 'passed_female' => 10,
    ];

    private FiscalYearRecord $year;

    private AcademyRecord $gta;

    private AcademyRecord $dta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-05-04 09:00');
        $this->year = FiscalYearRecord::query()->create(['year' => 2026, 'status' => FiscalYearStatus::Active]);
        $this->gta = AcademyRecord::query()->create(['fiscal_year_id' => $this->year->id, 'code' => 'GTA']);
        $this->dta = AcademyRecord::query()->create(['fiscal_year_id' => $this->year->id, 'code' => 'DTA']);
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    /**
     * @param  array<string, array{0: string, 1: string, 2?: AcademyRecord, 3?: list<array{opens_on: string, closes_on: string, url?: string}>}>  $trainings  Tema => mulai, selesai, akademi, gelombang
     * @param  array<string, mixed>  $input
     */
    private function execution(string $location, array $trainings, array $input = [], PlanStatus $plan = PlanStatus::Approved): ExecutionRecord
    {
        $this->post('/executions', [
            'action' => 'draft', 'delivery_mode' => 'luring', 'region' => 'jawa_tengah', 'location' => $location, 'location_batch' => '', 'placement' => 'terpisah',
            'period_start' => collect(array_column($trainings, 0))->min(), 'period_end' => collect(array_column($trainings, 1))->max(),
            'trainings' => array_map(fn (string $theme, array $row): array => [
                ...TrainingFormRow::blank(), 'academy_id' => ($row[2] ?? $this->gta)->id, 'theme_id' => Themes::id($theme), 'level' => 'dasar',
                'starts_on' => $row[0], 'ends_on' => $row[1], 'waves' => array_map(fn (array $wave): array => ['url' => '', ...$wave], $row[3] ?? []),
            ], array_keys($trainings), $trainings),
            ...$input,
        ])->assertSessionHasNoErrors();

        $execution = ExecutionRecord::query()->latest('id')->firstOrFail();
        $execution->update(['plan_status' => $plan]);

        return $execution;
    }

    private function training(string $theme): TrainingRecord
    {
        return TrainingRecord::query()->where('theme_id', Themes::id($theme))->firstOrFail();
    }

    public function test_bell_lists_actions_on_every_page_and_links_to_the_missing_field(): void
    {
        $partner = PartnerRecord::query()->create(['name' => 'Dinas Uji', 'normalized_name' => 'dinas uji', 'region' => WorkRegion::JawaTengah]);
        $execution = $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07'], 'PDAI' => ['2026-05-04', '2026-05-04']], ['partner_ids' => [$partner->id]]);
        $letter = $execution->letters()->firstOrFail();
        $minutes = EvidenceRecord::query()->where('training_id', $this->training('VD')->id)->where('name', 'BA Peserta')->firstOrFail();
        $decree = EvidenceRecord::query()->where('training_id', $this->training('VD')->id)->where('name', 'SK Peserta')->firstOrFail();
        $minutes->update(['url' => self::LINK]);

        // Dua baris surat peserta, dua silabus, satu SPF, dan ST Panitia, katering, serta penginapan satu kali.
        foreach (['/partners', '/dashboard', '/calendar'] as $page) {
            $this->get($page)->assertOk()->assertSee('aria-label="Perlu tindakan, 8 tindakan"', false);
        }

        $this->get('/actions')->assertOk()
            ->assertSeeText('8 tindakan, TA 2026')
            ->assertSeeText('BA, SK, dan ST Peserta (2)')
            ->assertSeeText('SK dan ST Peserta belum ada')
            ->assertSeeText('GTA · VD, Kab. Jepara · Dimulai hari ini')
            ->assertSeeText('Bukti lain (5)')
            ->assertSeeText('Kab. Jepara, seluruh pelaksanaan')
            ->assertSee(e(route('executions.show', [$execution->id, 'pelatihan' => $this->training('VD')->id, 'panel' => 'ubah-bukti', 'bukti' => $decree->id])), false)
            ->assertSee(e(route('executions.show', [$execution->id, 'spf' => $letter->id])), false);

        $letter->update(['status' => LetterStatus::Sent]);
        $this->get('/actions')->assertSeeText('7 tindakan, TA 2026')->assertDontSeeText('SPF belum terkirim');
    }

    public function test_reminder_before_the_start_mentions_working_days_and_open_registration(): void
    {
        $this->travelTo('2026-04-29 09:00');
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07', $this->gta, [['opens_on' => '2026-04-13', 'closes_on' => '2026-05-03']]]]);

        $this->get('/dashboard')->assertSeeText('Perlu disiapkan')
            ->assertSeeText('Mulai Senin, 4 Mei 2026, 3 hari kerja lagi. Pendaftaran tutup 3 Mei 2026.')
            ->assertSeeText('Tutup 3 Mei 2026, 4 hari lagi');

        $this->travelTo('2026-05-01 09:00');
        $this->get('/dashboard')->assertSeeText('Prioritas')->assertSeeText('1 hari kerja lagi');

        $this->travelTo('2026-05-03 09:00');
        $this->get('/dashboard')->assertSeeText('Tutup hari ini')->assertSeeText('Pendaftaran tutup hari ini.');
    }

    public function test_plans_waiting_for_a_decision_are_listed(): void
    {
        $this->execution('Kab. Kudus', ['VD' => ['2026-08-03', '2026-08-04']], plan: PlanStatus::Submitted);
        $returned = $this->execution('Kab. Demak', ['VD' => ['2026-08-10', '2026-08-11']], plan: PlanStatus::Returned);

        $this->get('/actions')->assertSeeText('Rencana (2)');
        $this->get('/dashboard')->assertSeeText('Kab. Kudus · Mulai 3 Agustus 2026')->assertSeeText('Tinjau rencana')
            ->assertSeeText('Rencana dikembalikan')->assertSee(route('executions.edit', $returned), false)
            ->assertSeeText('Belum ada pelaksanaan pada periode ini.');
    }

    public function test_finished_training_asks_for_its_result_and_then_the_report(): void
    {
        $this->execution('BKD DIY', ['PAIP' => ['2026-04-27', '2026-04-30']]);
        $training = $this->training('PAIP');

        $this->get('/actions')->assertSeeText('Hasil peserta belum diisi')->assertSeeText('Selesai 30 April 2026')
            ->assertSee(route('results.edit', $training), false)->assertDontSeeText('Tautan laporan pelatihan belum diisi');
        $this->get('/dashboard')->assertSeeText('Hasil terisi pada 0 dari 1 pelatihan selesai')->assertSeeText('Belum ada hasil peserta yang diisi.')->assertSeeText('Isi hasil 1 pelatihan');

        $this->put("/results/{$training->id}", self::RESULT)->assertSessionHasNoErrors();

        $this->get('/actions')->assertDontSeeText('Hasil peserta belum diisi')->assertSeeText('Tautan laporan pelatihan belum diisi');
        $this->get('/dashboard')->assertSeeText('Hasil terisi pada 1 dari 1 pelatihan selesai')->assertSeeText('40 lulus dari 50 onboarding')
            ->assertSeeText('L 40 · P 11')->assertDontSeeText('Isi hasil 1 pelatihan');
        $this->get('/dashboard?akademi='.$this->dta->id)->assertSeeText('Belum ada pelatihan yang selesai')->assertSeeText('Perlu tindakan');
    }

    public function test_ongoing_training_opens_its_accountability_list(): void
    {
        $execution = $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07']]);
        $training = $this->training('VD');
        $execution->evidences()->where('name', 'ST Panitia')->update(['url' => self::LINK]);

        $this->get('/dashboard')->assertSeeText('Sedang berjalan')->assertSee('pertanggungjawaban='.$training->id, false)->assertDontSeeText('Daftar pertanggungjawaban');
        $this->get('/dashboard?pertanggungjawaban='.$training->id)->assertSeeText('Daftar pertanggungjawaban')
            ->assertSeeText('1. ST Panitia')->assertSeeText('Diisi setelah selesai')->assertSeeText('Buka detail pelaksanaan')
            ->assertSee('panel=silabus', false)->assertDontSee(self::LINK, false);
        $this->get('/dashboard?pertanggungjawaban=999999')->assertOk()->assertDontSeeText('Daftar pertanggungjawaban');
    }

    public function test_employee_monitors_without_actions(): void
    {
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07']]);
        $this->actingAs(User::factory()->create());

        $this->get('/dashboard?pertanggungjawaban='.$this->training('VD')->id)->assertOk()
            ->assertSeeText('Pelaksanaan minggu ini')->assertSeeText('GTA · VD (4–7 Mei)')->assertSeeText('Daftar pertanggungjawaban')
            ->assertDontSeeText('Perlu tindakan')->assertDontSeeText('Isi tautan')->assertDontSeeText('Isi target PK');
        $this->get('/calendar')->assertOk()->assertDontSeeText('Tambah pelaksanaan');
        $this->get('/actions')->assertForbidden();
    }

    public function test_closing_warning_runs_from_december_until_the_evidence_is_complete(): void
    {
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07'], 'PDAI' => ['2026-05-04', '2026-05-04'], 'AICC' => ['2026-05-04', '2026-05-04'], 'FPDM' => ['2026-05-04', '2026-05-04']]);
        $this->training('PDAI')->update(['cancelled_at' => now()]);

        $this->travelTo('2026-11-30 09:00');
        $this->get('/dashboard')->assertDontSeeText('pelatihan belum lengkap');

        $this->travelTo('2026-12-05 09:00');
        $this->get('/dashboard')->assertSeeText('Bukti 3 pelatihan belum lengkap')->assertSeeText('Lengkapi paling lambat 15 Desember 2026, 10 hari lagi.')
            ->assertSeeText('Kurang: ST Panitia, Bukti katering, Bukti penginapan, Silabus, BA Peserta, SK Peserta, ST Peserta, dan Laporan');

        $this->travelTo('2026-12-15 09:00');
        $this->get('/dashboard')->assertSeeText('Lengkapi paling lambat hari ini, 15 Desember 2026.');

        $this->travelTo('2026-12-16 09:00');
        $this->get('/dashboard')->assertSeeText('Batas tutup buku 15 Desember 2026 sudah lewat. Bukti masih dapat dilengkapi.');

        EvidenceRecord::query()->update(['url' => self::LINK]);
        TrainingRecord::query()->update(['syllabus_url' => self::LINK]);
        $this->get('/dashboard')->assertDontSeeText('pelatihan belum lengkap');
    }

    public function test_achievement_shows_the_date_of_the_manual_data(): void
    {
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07']]);
        $this->get('/dashboard')->assertSeeText('Target PK 2026 belum diisi')->assertSeeText('Isi target PK');

        PerformanceIndicatorRecord::query()->create(['fiscal_year_id' => $this->year->id, 'name' => 'Indikator Uji', 'unit' => 'orang', 'target' => 200, 'realization' => 50, 'data_date' => '2026-04-30']);
        $this->get('/dashboard')->assertSeeText('50 orang dari target 200 orang')->assertSeeText('Capaian: 25%. Data per 30 April 2026');
    }

    public function test_dashboard_range_and_filters(): void
    {
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07']]);
        $this->execution('SMK Uji', ['Operator' => ['2026-04-27', '2026-05-27', $this->dta]], ['delivery_mode' => 'mandiri']);

        $this->get('/dashboard')->assertSeeText('Pelaksanaan minggu ini')->assertSeeText('Minggu ini: 4–10 Mei 2026')->assertSeeText('3 minggu sebelum dan sesudah minggu ini: 13 April–31 Mei 2026')->assertSeeText('Berlanjut')->assertSee('from-1 to-5', false);
        $this->get('/dashboard?mode=mandiri')->assertDontSeeText('GTA · VD (4–7 Mei)')->assertSeeText('DTA · Operator (27 April–27 Mei)');
        $this->get('/dashboard?rentang=minggu_2026-05-11')->assertSeeText('Pelaksanaan 11–17 Mei 2026')->assertDontSeeText('GTA · VD (4–7 Mei)');
        $this->get('/dashboard?rentang=bulan_2026-05-04&wilayah=diy')->assertSeeText('Pelaksanaan 13 April–31 Mei 2026')->assertSeeText('Tidak ada pelatihan yang cocok dengan penyaring ini pada periode ini.');
        $this->get('/dashboard?rentang=rusak&akademi=abc&mode=lain')->assertOk()->assertSeeText('Pelaksanaan minggu ini');
    }

    public function test_dashboard_timeline_shows_registration_before_the_training_starts(): void
    {
        $wave = [['opens_on' => '2026-05-01', 'closes_on' => '2026-05-08']];
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-18', '2026-05-20', $this->gta, $wave]], ['period_start' => '2026-05-04']);

        $this->get('/dashboard')->assertSeeText('Kab. Jepara')->assertSeeText('Pendaftaran GTA · VD (1–8 Mei)')
            ->assertDontSeeText('Tidak ada pendaftaran atau pelatihan pada rentang ini.');
    }

    public function test_date_picker_counts_shown_executions_per_day(): void
    {
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-05'], 'AICC' => ['2026-05-04', '2026-05-05']]);
        $this->execution('SMK Uji', ['Operator' => ['2026-05-05', '2026-05-05', $this->dta]]);
        $cancelled = $this->execution('Kab. Batal', ['Batal' => ['2026-05-05', '2026-05-05']]);
        $cancelled->trainings()->update(['cancelled_at' => now()]);
        $this->actingAs(User::factory()->create());

        foreach (['/calendar?tanggal=2026-05-04', '/dashboard?rentang=minggu_2026-05-04'] as $url) {
            $this->get($url)->assertOk()->assertSee('data-counts="'.e('{"2026-05-04":1,"2026-05-05":2}').'"', false)->assertSee('data-last="2026-12-31"', false);
            $this->get($url.'&akademi='.$this->dta->id)->assertSee('data-counts="'.e('{"2026-05-05":1}').'"', false);
        }
    }

    public function test_calendar_shows_registration_and_the_selected_training(): void
    {
        $wave = [['opens_on' => '2026-04-13', 'closes_on' => '2026-05-03']];
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07', $this->gta, $wave], 'PDAI' => ['2026-05-04', '2026-05-04']], plan: PlanStatus::Draft);
        $training = $this->training('VD');

        $this->get('/calendar')->assertOk()->assertSeeText('13 April–31 Mei 2026')->assertSeeText('4–7 Mei 2026 · 2 pelatihan · Rencana: Draf')
            ->assertSeeText('Pendaftaran GTA · VD (13 April–3 Mei)')->assertSee('from-22 to-26', false)->assertDontSeeText('Ringkasan pelatihan terpilih');
        $this->get('/calendar?pelatihan='.$training->id)->assertSeeText('Ringkasan pelatihan terpilih')->assertSeeText('Tanggal pelaksanaan')->assertSeeText('0 dari 7 lengkap');
        $this->get('/calendar?tampilan=daftar')->assertSee('class="schedule-list"', false)->assertDontSee('timeline-head', false);
        $this->get('/calendar?tampilan=minggu&tanggal=2026-05-11')->assertSeeText('11–17 Mei 2026')->assertSeeText('Belum ada pelaksanaan pada periode ini.');
        $this->get('/calendar?tanggal=rusak&wilayah=bali')->assertSeeText('Hapus penyaring');
    }

    public function test_overlapping_executions_at_one_place_are_grouped_with_their_partner(): void
    {
        $partner = PartnerRecord::query()->create(['name' => 'Mitra A', 'normalized_name' => 'mitra a', 'region' => WorkRegion::JawaTengah]);
        $this->execution('Kab. Cilacap', ['VD' => ['2026-05-04', '2026-05-07']], ['partner_ids' => [$partner->id]]);
        $this->execution('Kab. Demak', ['AICC' => ['2026-05-05', '2026-05-05']]);

        $this->get('/calendar')->assertDontSeeText('pelaksanaan beririsan')->assertDontSeeText('Mitra A');

        $this->execution('KAB CILACAP', ['PDAI' => ['2026-05-06', '2026-05-08']], ['training_venue' => 'Gedung B']);

        foreach (['/dashboard', '/calendar', '/calendar?tampilan=daftar'] as $page) {
            $this->get($page)->assertOk()->assertSeeText('2 pelaksanaan beririsan')->assertSeeInOrder(['Kab. Cilacap', 'Mitra A', 'Gedung B', 'Kab. Demak'])
                ->assertSee('aria-label="Kab. Cilacap, Gedung B"', false);
        }

        $this->execution('Kab. Cilacap', ['FPDM' => ['2026-05-08', '2026-05-08']]);
        $this->get('/calendar')->assertSeeText('3 pelaksanaan beririsan')->assertSeeText('Mitra belum dipilih');
    }

    public function test_each_registration_opens_its_own_training(): void
    {
        $wave = [['opens_on' => '2026-04-13', 'closes_on' => '2026-05-03', 'url' => self::LINK]];
        $this->execution('Kab. Demak', ['VD' => ['2026-05-04', '2026-05-07', $this->gta, $wave], 'PDAI' => ['2026-05-04', '2026-05-07', $this->gta, $wave]]);
        $training = $this->training('PDAI');

        $this->get('/calendar')->assertSeeText('Pendaftaran GTA · VD (13 April–3 Mei)')->assertSeeText('Pendaftaran GTA · PDAI (13 April–3 Mei)')->assertDontSee(self::LINK);
        $this->get('/calendar?tanggal=2026-04-15&tampilan=minggu')->assertSee('pelatihan='.$training->id.'#ringkasan', false);
        $this->get('/calendar?tanggal=2026-04-15&pelatihan='.$training->id)->assertSeeText('Buka pendaftaran')->assertSee('href="'.self::LINK.'"', false);
        $this->get('/dashboard?rentang=minggu_2026-04-15')->assertSee(route('executions.show', [$training->execution_id, 'pelatihan' => $training->id]), false);
    }

    public function test_execution_outside_its_training_dates_is_still_listed(): void
    {
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07']]);
        TrainingRecord::query()->update(['starts_on' => null, 'ends_on' => null]);

        $this->get('/calendar')->assertSeeText('Kab. Jepara')->assertSeeText('Tidak ada pendaftaran atau pelatihan pada rentang ini.');
    }

    public function test_other_fiscal_year_starts_at_its_nearest_day(): void
    {
        $next = FiscalYearRecord::query()->create(['year' => 2027, 'status' => FiscalYearStatus::Preparation]);
        $this->execution('Kab. Jepara', ['VD' => ['2026-05-04', '2026-05-07']]);
        $this->post('/fiscal-year/selected', ['fiscal_year_id' => $next->id]);

        $this->get('/calendar?tampilan=minggu')->assertSeeText('28 Desember 2026–3 Januari 2027')->assertDontSeeText('GTA · VD');
        PartnerRecord::query()->create(['name' => 'Dinas Uji', 'normalized_name' => 'dinas uji', 'region' => WorkRegion::JawaTengah]);
        User::factory()->create();
        $this->get('/dashboard')->assertSeeText('Belum ada pelaksanaan pada TA 2027.');
    }

    public function test_pages_without_a_fiscal_year_point_to_its_setup(): void
    {
        AcademyRecord::query()->delete();
        $this->year->delete();

        $this->get('/calendar')->assertOk()->assertSeeText('Tambah tahun anggaran');
        $this->get('/dashboard')->assertOk()->assertSeeText('Mulai dari pelaksanaan pertama');
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertSeeText('disiapkan oleh Super Admin');
    }

    public function test_page_query_count_does_not_grow_with_the_data(): void
    {
        $count = function (): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get('/dashboard')->assertOk();

            return count(DB::getQueryLog());
        };
        $this->execution('Lokasi 1', ['VD' => ['2026-05-04', '2026-05-07']]);
        $before = $count();
        $this->execution('Lokasi 2', ['PDAI' => ['2026-05-04', '2026-05-07'], 'AICC' => ['2026-05-04', '2026-05-07']]);

        $this->assertSame($before, $count());
    }
}
