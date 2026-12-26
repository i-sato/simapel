<?php

namespace Tests\Feature\Result;

use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Models\AcademyRecord;
use App\Models\AuditLog;
use App\Models\FiscalYearRecord;
use App\Models\TrainingRecord;
use App\Models\TrainingResultRecord;
use App\Models\User;
use App\View\TrainingFormRow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Themes;
use Tests\TestCase;

final class ResultTest extends TestCase
{
    use RefreshDatabase;

    private const COMPLETE = [
        'registered_male' => 40, 'registered_female' => 11, 'accepted_male' => 39, 'accepted_female' => 11,
        'onboarded_male' => 39, 'onboarded_female' => 11, 'passed_male' => 30, 'passed_female' => 10,
    ];

    private AcademyRecord $dta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-06-01 09:00');
        $year = FiscalYearRecord::query()->create(['year' => 2026, 'status' => FiscalYearStatus::Active]);
        $this->dta = AcademyRecord::query()->create(['fiscal_year_id' => $year->id, 'code' => 'DTA']);
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    private function training(string $theme, string $endsOn = '2026-05-15', string $certification = 'tidak_ada'): TrainingRecord
    {
        $this->post('/executions', [
            'action' => 'draft', 'delivery_mode' => 'luring', 'region' => 'jawa_tengah', 'location' => 'Kab. Jepara', 'location_batch' => '', 'placement' => 'terpisah',
            'period_start' => '2026-05-11', 'period_end' => $endsOn,
            'trainings' => [[
                ...TrainingFormRow::blank(), 'academy_id' => $this->dta->id, 'theme_id' => Themes::id($theme), 'level' => 'dasar', 'starts_on' => '2026-05-11', 'ends_on' => $endsOn,
                'certification' => $certification,
            ]],
        ])->assertSessionHasNoErrors();

        return TrainingRecord::query()->latest('id')->firstOrFail();
    }

    public function test_empty_states_explain_the_next_step(): void
    {
        $this->get('/results')->assertOk()->assertSeeText('Belum ada pelatihan yang dapat diisi hasilnya.');

        $ongoing = $this->training('Tema Berjalan', '2026-06-01');
        $this->get('/results')->assertSeeText('Belum ada pelatihan yang dapat diisi hasilnya.');
        $this->get("/results/{$ongoing->id}/edit")->assertRedirect('/results')->assertSessionHas('warning');
        $this->put("/results/{$ongoing->id}", self::COMPLETE)->assertSessionHasErrors('general');

        $this->assertSame(0, TrainingResultRecord::query()->count());
    }

    public function test_page_without_a_fiscal_year_points_to_its_setup(): void
    {
        $this->dta->delete();
        FiscalYearRecord::query()->delete();

        $this->get('/results')->assertOk()->assertSeeText('Tambah tahun anggaran');
        $this->actingAs(User::factory()->create())->get('/results')->assertSeeText('disiapkan oleh Super Admin');
    }

    public function test_complete_result_moves_to_the_filled_tab_and_shows_on_the_detail_page(): void
    {
        $training = $this->training('Tema A');
        $this->training('Tema B');

        $this->get('/results')->assertSeeText('Perlu diisi (2)')->assertSeeText('Sudah diisi (0)')->assertSeeText('Belum dapat dihitung');
        $this->get("/results/{$training->id}/edit")->assertOk()->assertSeeText('Menyelesaikan seluruh modul')->assertDontSeeText('Minimal 90% modul')->assertSeeText('Pelatihan ini tanpa sertifikasi.');
        $this->dta->update(['onboarding_criterion' => 'Minimal 90% modul']);
        $this->get("/results/{$training->id}/edit")->assertSeeText('Minimal 90% modul');
        $this->put("/results/{$training->id}", self::COMPLETE)->assertRedirect('/results?tab=sudah');

        $this->get('/results?tab=sudah')->assertSeeText('Perlu diisi (1)')->assertSeeText('Sudah diisi (1)')->assertSeeText('DTA · Tema A')->assertSeeText('80%')->assertDontSeeText('DTA · Tema B');
        $this->get("/executions/{$training->execution_id}")->assertSeeText('Pendaftar 51, Diterima 50, Onboarding 50, Lulus 40. Persentase lulus 80%');
        $this->get("/results/{$training->id}/edit")->assertSee('value="40"', false)->assertSeeText('40 lulus dari 50 onboarding');
        $this->assertSame(1, AuditLog::query()->where('event_type', AuditEventType::ResultRecorded)->count());
    }

    public function test_partial_and_total_only_results_are_kept(): void
    {
        $training = $this->training('Tema A');
        $this->put("/results/{$training->id}", ['totals_only' => '1', 'registered_male' => 5, 'registered_total' => 51])->assertRedirect('/results');

        $result = TrainingResultRecord::query()->sole();
        $this->assertSame([51, null], [$result->registered_total, $result->accepted_total]);
        $this->assertNull($result->toDomain()->registered->male);
        $this->get('/results')->assertSeeText('Perlu diisi (1)')->assertSeeText('Ubah hasil');

        $this->put("/results/{$training->id}", self::COMPLETE)->assertRedirect('/results?tab=sudah');
        $this->assertSame([51, 40], [$result->refresh()->registered_total, $result->passed_total]);
    }

    public function test_certified_training_needs_certification_counts(): void
    {
        $training = $this->training('Tema A', certification: 'skkni');
        $this->put("/results/{$training->id}", self::COMPLETE)->assertRedirect('/results');
        $this->put("/results/{$training->id}", [...self::COMPLETE, 'certified' => 45, 'competent' => 36])->assertRedirect('/results?tab=sudah');

        $this->get("/results/{$training->id}/edit")->assertSeeText('SKKNI')->assertSeeText('36 kompeten dari 45 peserta sertifikasi')->assertSeeText('112,5%');
    }

    public function test_wrong_numbers_return_to_the_form_with_the_input(): void
    {
        $training = $this->training('Tema A');
        $edit = "/results/{$training->id}/edit";

        $this->from($edit)->put("/results/{$training->id}", [...self::COMPLETE, 'passed_male' => 41])->assertRedirect($edit)->assertSessionHasErrors(['passed' => 'Jumlah lulus tidak boleh melebihi onboarding (50).']);
        $this->from($edit)->followingRedirects()->put("/results/{$training->id}", [...self::COMPLETE, 'passed_male' => 41])->assertSee('value="41"', false)->assertSeeText('Jumlah lulus tidak boleh melebihi onboarding (50).');
        $this->put("/results/{$training->id}", ['registered_male' => 'banyak'])->assertSessionHasErrors('registered_male');
        $this->put("/results/{$training->id}", [])->assertSessionHasErrors('registered');
    }

    public function test_filters_narrow_both_tabs(): void
    {
        $this->training('Tema A');
        $this->training('Tema B');

        $this->get('/results?q=Tema+A&akademi='.$this->dta->id.'&wilayah=jawa_tengah')->assertSeeText('Perlu diisi (1)')->assertSeeText('DTA · Tema A')->assertDontSeeText('DTA · Tema B');
        $this->get('/results?wilayah=di_yogyakarta&q=xyz')->assertSeeText('Tidak ada pelatihan yang cocok dengan penyaring ini.');
        $this->get('/results?tab=sudah')->assertSeeText('Belum ada pelatihan yang seluruh jumlahnya terisi.');
    }

    public function test_employees_see_results_but_cannot_change_them(): void
    {
        $training = $this->training('Tema A');
        $this->actingAs(User::factory()->create());

        $this->get('/results')->assertOk()->assertSeeText('DTA · Tema A')->assertDontSeeText('Isi hasil');
        $this->get("/results/{$training->id}/edit")->assertForbidden();
        $this->put("/results/{$training->id}", self::COMPLETE)->assertForbidden();
    }
}
