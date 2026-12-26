<?php

namespace Tests\Feature\Execution;

use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\PlanStatus;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Domain\Partner\Partner;
use App\Domain\Shared\WorkRegion;
use App\Models\AcademyRecord;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\PartnerRecord;
use App\Models\ThemeRecord;
use App\Models\TrainingRecord;
use App\Models\User;
use App\View\TrainingFormRow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Themes;
use Tests\TestCase;

final class ExecutionManagementTest extends TestCase
{
    use RefreshDatabase;

    private FiscalYearRecord $year;

    private AcademyRecord $gta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-05-05 09:00');
        $this->year = FiscalYearRecord::query()->create(['year' => 2026, 'status' => FiscalYearStatus::Active]);
        $this->gta = AcademyRecord::query()->create(['fiscal_year_id' => $this->year->id, 'code' => 'GTA']);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function training(array $values = []): array
    {
        return [...TrainingFormRow::blank(), 'academy_id' => $this->gta->id, 'theme_id' => Themes::id('VD'), 'level' => 'dasar', 'starts_on' => '2026-05-04', 'ends_on' => '2026-05-07', ...$values];
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function payload(array $values = []): array
    {
        return [
            'action' => 'draft', 'delivery_mode' => 'luring', 'region' => 'jawa_tengah', 'location' => 'Kab. Jepara', 'location_batch' => '',
            'period_start' => '2026-05-04', 'period_end' => '2026-05-08', 'trainings' => [$this->training()], ...$values,
        ];
    }

    private function saved(string $location = 'Kab. Jepara', bool $approved = false): ExecutionRecord
    {
        $this->post('/executions', $this->payload(['location' => $location, 'action' => $approved ? 'submit' : 'draft']))->assertSessionHasNoErrors();
        $execution = ExecutionRecord::query()->latest('id')->firstOrFail();

        if ($approved) {
            $this->post("/executions/{$execution->id}/approve")->assertSessionHasNoErrors();
        }

        return $execution->refresh();
    }

    private function asSuperAdmin(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    public function test_employee_reads_but_cannot_change_executions(): void
    {
        $this->asSuperAdmin();
        $execution = $this->saved(approved: true);
        $training = $execution->trainings->sole();
        $this->actingAs(User::factory()->create());

        $this->get('/trainings')->assertOk()->assertSee('GTA · VD')->assertDontSee('Tambah pelaksanaan');
        $this->get("/executions/{$execution->id}")->assertOk()->assertSee('4–7 Mei 2026')->assertDontSee('Batalkan pelatihan');

        foreach (['/executions/create', '/executions/overlaps', '/executions/day-counts?bulan=2026-05', "/executions/{$execution->id}/edit"] as $path) {
            $this->get($path)->assertForbidden();
        }

        foreach (['', "/{$execution->id}/submit", "/{$execution->id}/approve", "/{$execution->id}/return", "/{$execution->id}/trainings/{$training->id}/cancel", "/{$execution->id}/trainings/{$training->id}/restore"] as $path) {
            $this->post('/executions'.$path, $this->payload())->assertForbidden();
        }

        $this->put("/executions/{$execution->id}", $this->payload())->assertForbidden();
        $this->assertSame(1, ExecutionRecord::query()->count());
    }

    public function test_two_different_trainings_may_overlap_at_one_location(): void
    {
        $this->asSuperAdmin();
        $this->saved();

        $this->from('/executions/create')->followingRedirects()->post('/executions', $this->payload(['location' => 'KAB JEPARA', 'trainings' => [7 => $this->training(['theme_id' => Themes::id('AICC'), 'level' => ''])]]))
            ->assertSee('Tambahkan pelatihan ke pelaksanaan ini')
            ->assertSee('name="trainings[7][theme_id]"', false)
            ->assertSeeInOrder(['value="'.Themes::id('AICC').'"', 'selected', 'AICC</option>'], false);

        $target = ExecutionRecord::query()->sole();
        $this->post('/executions', ['action' => 'draft', 'placement' => (string) $target->id, 'trainings' => [$this->training(['theme_id' => Themes::id('AICC')])]])
            ->assertSessionHasNoErrors()->assertRedirect("/executions/{$target->id}");
        $this->assertSame(['VD', 'AICC'], $target->trainings()->get()->pluck('theme')->all());

        $this->post('/executions', $this->payload(['location' => 'KAB JEPARA']))->assertSessionHasNoErrors();
        $this->assertSame(2, ExecutionRecord::query()->count());
    }

    public function test_all_fields_are_stored_and_shown_in_the_edit_form(): void
    {
        $this->asSuperAdmin();
        $this->post('/executions', $this->payload(['location_batch' => '2', 'trainings' => [$this->training([
            'batch' => '3', 'target_participants' => '1500', 'training_hours' => '40', 'syllabus_url' => 'https://contoh.test/silabus',
            'certification' => 'skkni', 'certification_body' => 'LSP Uji', 'has_mid_test' => '1', 'audience' => 'disabilitas',
        ])]]))->assertSessionHasNoErrors();
        $execution = ExecutionRecord::query()->sole();

        $this->get("/executions/{$execution->id}")->assertSee('1.500')->assertSee('LSP Uji')->assertSee('Disabilitas')->assertSee('https://contoh.test/silabus');
        $this->get("/executions/{$execution->id}/edit")
            ->assertSee('value="Kab. Jepara"', false)->assertSee('value="2026-05-04"', false)
            ->assertSee('value="LSP Uji"', false)->assertSee('value="skkni" selected', false);
    }

    public function test_plan_review_flow_and_locked_edit(): void
    {
        $this->asSuperAdmin();
        $this->post('/executions', $this->payload(['action' => 'submit']))->assertSessionHasNoErrors();
        $execution = ExecutionRecord::query()->sole();
        $url = "/executions/{$execution->id}";

        $this->get("{$url}/edit")->assertRedirect($url)->assertSessionHas('warning');
        $this->get("{$url}?panel=kembalikan")->assertSee('<dialog', false);
        $this->post("{$url}/return", ['return_note' => ''])->assertSessionHasErrors('return_note');
        $this->post("{$url}/return", ['return_note' => 'Perbaiki target.'])->assertSessionHasNoErrors();
        $this->get($url)->assertSee('Catatan perbaikan')->assertSee('Perbaiki target.')->assertSee('Perbaiki rencana');
        $this->post("{$url}/submit")->assertSessionHasNoErrors();
        $this->post("{$url}/approve")->assertSessionHasNoErrors();
        $this->assertSame(PlanStatus::Approved, $execution->refresh()->plan_status);
        $this->from($url)->post("{$url}/approve")->assertSessionHasErrors('plan');

        $this->assertDatabaseHas('audit_logs', ['event_type' => AuditEventType::ExecutionPlanReturned->value, 'subject_id' => $execution->id]);
        $this->assertDatabaseMissing('audit_logs', ['description' => 'Perbaiki target.']);
    }

    public function test_update_adds_changes_and_removes_trainings(): void
    {
        $this->asSuperAdmin();
        $execution = $this->saved();
        $existing = $execution->trainings->sole();

        $this->put("/executions/{$execution->id}", $this->payload(['trainings' => [
            $this->training(['id' => $existing->id, 'theme_id' => Themes::id('VD Baru')]), $this->training(['theme_id' => Themes::id('AICC')]),
        ]]))->assertSessionHasNoErrors();
        $this->assertSame(['VD Baru', 'AICC'], $execution->trainings()->get()->pluck('theme')->all());

        $this->put("/executions/{$execution->id}", $this->payload(['trainings' => [$this->training(['id' => $existing->id])]]))->assertSessionHasNoErrors();
        $this->assertSame([$existing->id], $execution->trainings()->pluck('id')->all());
    }

    public function test_training_cancellation_belongs_to_its_execution(): void
    {
        $this->asSuperAdmin();
        $execution = $this->saved(approved: true);
        $other = $this->saved('BKD DIY', approved: true);
        $training = $execution->trainings->sole();

        $this->from('/trainings')->post("/executions/{$other->id}/trainings/{$training->id}/cancel")->assertSessionHasErrors('trainings');
        $this->post("/executions/{$execution->id}/trainings/{$training->id}/cancel")->assertSessionHasNoErrors();
        $this->assertNotNull($training->refresh()->cancelled_at);
        $this->get("/executions/{$execution->id}")->assertSee('Dibatalkan')->assertSee('Pulihkan');
        $this->post("/executions/{$execution->id}/trainings/{$training->id}/restore")->assertSessionHasNoErrors();
        $this->assertNull($training->refresh()->cancelled_at);
    }

    public function test_invalid_input_is_reported_per_field(): void
    {
        $this->asSuperAdmin();
        $this->from('/executions/create');

        $this->post('/executions', $this->payload(['location' => '', 'delivery_mode' => 'x', 'trainings' => [$this->training(['level' => 'x', 'starts_on' => '04/05/2026'])]]))
            ->assertSessionHasErrors(['location', 'delivery_mode', 'trainings.0.level', 'trainings.0.starts_on']);
        $this->post('/executions', $this->payload(['period_end' => '2026-05-01']))->assertSessionHasErrors('period_end');
        $this->post('/executions', $this->payload(['trainings' => [$this->training(['syllabus_url' => 'javascript:alert(1)'])]]))->assertSessionHasErrors('trainings.0.syllabus_url');
        $this->post('/executions', $this->payload(['trainings' => 'x']))->assertSessionHasErrors('trainings');
        $this->post('/executions', $this->payload(['trainings' => ['x']]))->assertSessionHasErrors('trainings.0');
        $this->get('/executions/create')->assertOk();
        $this->assertSame(0, ExecutionRecord::query()->count());
    }

    public function test_dates_outside_the_period_and_after_closing_are_notices_only(): void
    {
        $this->asSuperAdmin();
        $this->post('/executions', $this->payload(['period_start' => '2026-12-10', 'period_end' => '2026-12-14', 'trainings' => [$this->training(['starts_on' => '2026-12-14', 'ends_on' => '2026-12-18'])]]))->assertSessionHasNoErrors();

        $this->get('/executions/'.ExecutionRecord::query()->sole()->id)
            ->assertSee('Tanggal pelaksanaan GTA · VD berada di luar tanggal periode, 10–14 Desember 2026.')
            ->assertSee('Tanggal selesai melewati 15 Desember, batas tutup buku TA 2026.');
    }

    public function test_schedule_endpoints_report_counts_and_overlaps(): void
    {
        $this->asSuperAdmin();
        $execution = $this->saved();
        $other = $this->saved('BKD DIY');
        $other->update(['delivery_mode' => DeliveryMode::Online]);
        $partner = PartnerRecord::query()->create(['name' => 'PT Maju Jaya', 'normalized_name' => Partner::normalize('PT Maju Jaya'), 'region' => WorkRegion::Diy]);
        $other->letters()->create(['partner_id' => $partner->id, 'status' => LetterStatus::Draft]);

        $this->getJson('/executions/day-counts?bulan=2026-04')->assertOk()->assertJsonPath('2026-05-04', 2)->assertJsonMissingPath('2026-05-09');
        $this->getJson("/executions/day-counts?bulan=2026-05&kecuali={$execution->id}")->assertJsonPath('2026-05-08', 1);
        $this->getJson('/executions/day-counts?bulan=x')->assertUnprocessable();

        $query = http_build_query(['location' => 'kab jepara', 'period_start' => '2026-05-08', 'period_end' => '2026-05-09']);
        $this->get("/executions/overlaps?{$query}")->assertSee('Ada 1 pelaksanaan lain di lokasi dan tanggal ini')->assertSee('· Luring')->assertSee('Mitra belum dipilih')->assertSee('Tambahkan pelatihan ke')->assertSeeInOrder(['1 pelaksanaan lain di tanggal yang beririsan', 'BKD DIY', '4–8 Mei 2026 · Daring', 'PT Maju Jaya · GTA · VD']);
        $other->trainings()->create([...$other->trainings()->firstOrFail()->only(['academy_id', 'level', 'method', 'audience', 'zoning', 'selection_flow', 'certification']), 'theme_id' => Themes::id('Batal'), 'cancelled_at' => now()]);
        $this->get("/executions/overlaps?{$query}")->assertSee('BKD DIY')->assertDontSee('Batal');
        $this->get("/executions/overlaps?{$query}&kecuali={$execution->id}")->assertDontSee('Tambahkan pelatihan ke');
        $this->get('/executions/overlaps?period_start=rusak&period_end=2026-05-09')->assertOk()->assertDontSee('pelaksanaan');
        $this->get('/executions/overlaps?period_start=2026-05-09&period_end=2026-05-08')->assertOk()->assertDontSee('pelaksanaan');
    }

    public function test_theme_must_come_from_the_list_and_may_not_be_newly_picked_when_inactive(): void
    {
        $this->asSuperAdmin();
        $execution = $this->saved();
        $training = $execution->trainings()->firstOrFail();
        $kept = $this->training(['id' => $training->id]);
        ThemeRecord::query()->whereKey(Themes::id('VD'))->update(['is_active' => false]);

        foreach (['', 'Tema ketikan', '999999', (string) Themes::id('VD')] as $theme) {
            $this->post('/executions', $this->payload(['location' => 'Kab. Lain', 'trainings' => [$this->training(['theme_id' => $theme])]]))->assertSessionHasErrors('trainings.0.theme_id');
        }

        $this->put("/executions/{$execution->id}", $this->payload(['trainings' => [$kept]]))->assertSessionHasNoErrors();
        $this->get("/executions/{$execution->id}/edit")->assertOk()->assertSee('VD (nonaktif)');
        $this->assertSame(1, ExecutionRecord::query()->count());
    }

    public function test_next_batch_continues_the_same_theme_and_level_within_one_fiscal_year(): void
    {
        $this->asSuperAdmin();
        $batch = fn (string $theme, int $year = 2026, ?int $except = null, string $level = 'dasar'): mixed => $this->getJson('/executions/next-batch?'.http_build_query(['tema' => Themes::id($theme), 'level' => $level, 'tahun' => $year, 'kecuali' => $except]))->assertOk()->json('batch');
        $this->assertSame(1, $batch('VD'));

        $rows = [$this->training(['batch' => '4']), $this->training(['level' => 'menengah', 'batch' => '7']), $this->training(['theme_id' => Themes::id('AICC'), 'batch' => '9'])];
        $this->post('/executions', $this->payload(['trainings' => $rows]))->assertSessionHasNoErrors();
        $training = TrainingRecord::query()->where('batch', 4)->sole();
        $training->update(['cancelled_at' => now()]);

        $this->assertSame(5, $batch('VD'));
        $this->assertSame(8, $batch('VD', level: 'menengah'));
        $this->assertSame(1, $batch('VD', level: 'mahir'));
        $this->assertSame(10, $batch('AICC'));
        $this->assertSame(1, $batch('VD', 2027));
        $this->assertSame(1, $batch('VD', except: $training->id));

        $this->getJson('/executions/next-batch?tema=abc&level=lain')->assertJsonValidationErrors(['tema', 'level', 'tahun']);
        $this->actingAs(User::factory()->create())->getJson('/executions/next-batch?tema=1&level=dasar&tahun=2026')->assertForbidden();
    }

    public function test_training_list_filters_match_the_displayed_status(): void
    {
        $this->asSuperAdmin();
        $dates = ['Akan datang' => ['2026-05-06', '2026-05-07'], 'Berjalan' => ['2026-05-04', '2026-05-05'], 'Selesai' => ['2026-05-01', '2026-05-04'], 'Tanpa tanggal' => ['', '']];
        $rows = array_map(fn (string $theme): array => $this->training(['theme_id' => Themes::id($theme), 'starts_on' => $dates[$theme][0], 'ends_on' => $dates[$theme][1]]), array_keys($dates));
        $this->post('/executions', $this->payload(['trainings' => $rows]))->assertSessionHasNoErrors();
        TrainingRecord::query()->create([...TrainingRecord::query()->firstOrFail()->only(['execution_id', 'academy_id', 'level', 'method', 'audience', 'zoning', 'selection_flow', 'certification']), 'theme_id' => Themes::id('Batal'), 'cancelled_at' => now()]);

        $expected = ['akan_datang' => ['Akan datang', 'Tanpa tanggal'], 'berjalan' => ['Berjalan'], 'selesai' => ['Selesai'], 'dibatalkan' => ['Batal']];

        foreach ($expected as $status => $themes) {
            $response = $this->get("/trainings?status={$status}");

            foreach (['Akan datang', 'Tanpa tanggal', 'Berjalan', 'Selesai', 'Batal'] as $theme) {
                in_array($theme, $themes, true) ? $response->assertSee("GTA · {$theme}") : $response->assertDontSee("GTA · {$theme}");
            }
        }

        $this->get('/trainings?q=jepara&wilayah=jawa_tengah&mode=luring&akademi='.$this->gta->id)->assertSee('GTA · Berjalan')->assertSee('Rencana: Draf');
        $this->get('/trainings?q=%25')->assertSee('Tidak ada pelatihan yang cocok');
        $this->get('/trainings?wilayah=bali')->assertSee('Tidak ada pelatihan yang cocok');
    }

    public function test_training_list_follows_the_selected_year(): void
    {
        $this->asSuperAdmin();
        $this->saved();
        $empty = FiscalYearRecord::query()->create(['year' => 2025, 'status' => FiscalYearStatus::Active]);
        $this->get('/fiscal-years')->assertDontSee('Hapus<', false);

        $this->withSession(['fiscal_year_id' => $empty->id])->get('/trainings')->assertSee('Belum ada pelatihan pada TA 2025')->assertDontSee('GTA · VD');
    }

    public function test_pages_explain_what_is_missing_before_a_year_exists(): void
    {
        $this->gta->delete();
        $this->year->delete();
        $this->asSuperAdmin();

        $this->get('/trainings')->assertSee('Tambah tahun anggaran');
        $this->get('/executions/create')->assertSee('Siapkan tahun anggaran dan akademi')->assertDontSee('id="execution-form"', false);
        $this->actingAs(User::factory()->create())->get('/trainings')->assertSee('Tahun anggaran disiapkan oleh Super Admin.');
    }
}
