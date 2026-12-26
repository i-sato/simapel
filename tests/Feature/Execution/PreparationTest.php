<?php

namespace Tests\Feature\Execution;

use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\LetterStatus;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Models\AcademyRecord;
use App\Models\AuditLog;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\PartnerRecord;
use App\Models\TrainingRecord;
use App\Models\User;
use App\View\TrainingFormRow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Themes;
use Tests\TestCase;

final class PreparationTest extends TestCase
{
    use RefreshDatabase;

    private AcademyRecord $dta;

    private PartnerRecord $partner;

    private User $admin;

    private User $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-05-05 09:00');
        $year = FiscalYearRecord::query()->create(['year' => 2026, 'status' => FiscalYearStatus::Active]);
        $this->dta = AcademyRecord::query()->create(['fiscal_year_id' => $year->id, 'code' => 'DTA']);
        $this->partner = PartnerRecord::query()->create(['name' => 'Politeknik Negeri Cilacap', 'normalized_name' => 'politeknik negeri cilacap', 'region' => 'jawa_tengah']);
        $this->employee = User::factory()->create(['name' => 'Panitia Uji']);
        $this->admin = User::factory()->superAdmin()->create();
        $this->actingAs($this->admin);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function training(array $values = []): array
    {
        return [
            ...TrainingFormRow::blank(), 'academy_id' => $this->dta->id, 'theme_id' => Themes::id('Tema A'), 'level' => 'dasar', 'starts_on' => '2026-05-11', 'ends_on' => '2026-05-15',
            'registration_quota' => '123', 'participant_list_url' => 'https://contoh.test/peserta', 'admin_ids' => [(string) $this->employee->id, ''],
            'instructors' => [['name' => 'Pengajar Uji', 'institution' => 'Kampus Uji'], ['name' => '', 'institution' => '']],
            'waves' => [['opens_on' => '2026-05-04', 'closes_on' => '2026-05-12', 'url' => 'https://contoh.test/daftar'], ['opens_on' => '2026-04-01', 'closes_on' => '2026-04-10', 'url' => '']],
            'region_targets' => [['area' => 'Kab. Cilacap', 'participants' => '30']],
            ...$values,
        ];
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function payload(array $values = []): array
    {
        return [
            'action' => 'draft', 'delivery_mode' => 'luring', 'region' => 'jawa_tengah', 'location' => 'Politeknik Negeri Cilacap', 'location_batch' => '',
            'period_start' => '2026-05-11', 'period_end' => '2026-05-15', 'partner_ids' => [(string) $this->partner->id], 'committee_ids' => [(string) $this->employee->id],
            'training_venue' => 'Gedung Uji', 'opening_venue' => '', 'local_committee_count' => '4', 'catering_provider' => 'Katering Uji', 'lodging_provider' => '',
            'trainings' => [$this->training()], ...$values,
        ];
    }

    private function saved(string $location = 'Politeknik Negeri Cilacap'): ExecutionRecord
    {
        $this->post('/executions', $this->payload(['location' => $location]))->assertSessionHasNoErrors();

        return ExecutionRecord::query()->latest('id')->firstOrFail();
    }

    public function test_five_themes_of_one_execution_are_recorded_and_shown(): void
    {
        $quotas = [123, 86, 90, 208, 242];
        $trainings = array_map(fn (int $quota): array => $this->training(['theme_id' => Themes::id("Tema {$quota}"), 'registration_quota' => (string) $quota]), $quotas);
        $this->post('/executions', $this->payload(['trainings' => $trainings]))->assertSessionHasNoErrors();
        $execution = ExecutionRecord::query()->sole();

        $this->assertSame($quotas, $execution->trainings->pluck('registration_quota')->all());
        $this->assertSame(['2026-04-01', '2026-05-04'], TrainingRecord::query()->latest('id')->firstOrFail()->waves()->get()->map(fn ($wave) => $wave->opens_on->format('Y-m-d'))->all());
        $this->assertCount(1, $execution->trainings()->firstOrFail()->instructors()->get());

        $this->get("/executions/{$execution->id}")->assertOk()
            ->assertSeeText('Mitra: Politeknik Negeri Cilacap')->assertSeeText('Belum dibuat')->assertSeeText('Pendaftaran')->assertSeeText('4–12 Mei 2026')
            ->assertSeeText('Pengajar Uji, Kampus Uji')->assertSeeText('Kab. Cilacap 30')->assertDontSee('https://contoh.test/peserta')
            ->assertSeeText('Gedung Uji')->assertSee("/employees/{$this->employee->id}");
    }

    public function test_edit_form_repeats_saved_rows_and_an_unchanged_save_keeps_them(): void
    {
        $execution = $this->saved();
        $training = $execution->trainings->sole();
        $waveIds = $training->waves()->pluck('id')->all();

        $this->get("/executions/{$execution->id}/edit")->assertOk()
            ->assertSee('name="trainings[0][waves][1][closes_on]" value="2026-05-12"', false)
            ->assertSee('value="Kampus Uji"', false)->assertSee('value="Katering Uji"', false);

        $this->put("/executions/{$execution->id}", $this->payload(['trainings' => [$this->training(['id' => (string) $training->id])]]))->assertSessionHasNoErrors();
        $this->assertSame($waveIds, $training->waves()->pluck('id')->all());
        $this->assertSame(0, AuditLog::query()->where('event_type', AuditEventType::ExecutionUpdated->value)->count());

        $this->put("/executions/{$execution->id}", $this->payload(['delivery_mode' => 'daring', 'committee_ids' => [], 'trainings' => [$this->training(['id' => (string) $training->id, 'waves' => [], 'admin_ids' => []])]]))->assertSessionHasNoErrors();
        $execution->refresh();
        $this->assertNull($execution->training_venue);
        $this->assertCount(0, $execution->committee);
        $this->assertCount(0, $training->waves()->get());
        $this->get("/executions/{$execution->id}")->assertOk()->assertDontSeeText('Penyedia katering');
    }

    public function test_errors_point_to_the_row_and_keep_the_input(): void
    {
        $training = $this->training(['waves' => [3 => ['opens_on' => '2026-05-04', 'closes_on' => '2026-05-01', 'url' => '']]]);

        $this->from('/executions/create')->followingRedirects()->post('/executions', $this->payload(['trainings' => [7 => $training]]))->assertOk()
            ->assertSee('id="trainings-7-waves-3-closes_on-error"', false)->assertSee('value="Pengajar Uji"', false)->assertSee('value="Gedung Uji"', false);

        $this->post('/executions', $this->payload(['trainings' => [$this->training(['participant_list_url' => 'javascript:alert(1)'])]]))->assertSessionHasErrors('trainings.0.participant_list_url');
        $this->post('/executions', $this->payload(['partner_ids' => ['999']]))->assertSessionHasErrors('partner_ids');
        $this->post('/executions', $this->payload(['committee_ids' => 'semua', 'trainings' => 'rusak']))->assertSessionHasErrors(['committee_ids', 'trainings']);
        $this->assertSame(0, ExecutionRecord::query()->count());
    }

    public function test_letter_is_updated_from_the_panel_and_protects_its_partner(): void
    {
        $execution = $this->saved();
        $letter = $execution->letters->sole();
        $url = "/executions/{$execution->id}/letters/{$letter->id}";

        $this->get("/executions/{$execution->id}?spf={$letter->id}")->assertOk()->assertSee('Simpan SPF')->assertSeeText('Tidak diperlukan');
        $page = "/executions/{$execution->id}";
        $total = $execution->trainings->sole()->completeness()->total;
        $this->put($url, ['letter_status' => 'tidak_diperlukan'])->assertSessionHasNoErrors();
        $this->get($page)->assertSeeText('Tidak diperlukan')->assertSeeText(sprintf('dari %d lengkap', $total - 1));
        $this->put($url, ['letter_status' => 'terkirim', 'creator_id' => $this->employee->id, 'letter_url' => 'https://contoh.test/spf'])->assertSessionHasNoErrors();
        $this->assertSame(LetterStatus::Sent, $letter->refresh()->status);
        $this->assertSame(2, AuditLog::query()->where('event_type', AuditEventType::FacilitationLetterUpdated->value)->count());

        $this->put($url, ['letter_status' => 'hilang'])->assertSessionHasErrors('letter_status');
        $this->put($url, ['letter_status' => 'draft', 'letter_url' => 'http://contoh.test'])->assertSessionHasErrors('letter_url');
        $this->put("/executions/{$execution->id}", $this->payload(['partner_ids' => [], 'trainings' => [$this->training(['id' => (string) $execution->trainings->sole()->id])]]))->assertSessionHasErrors('partner_ids');

        $other = $this->saved('Kab. Lain');
        $this->put("/executions/{$other->id}/letters/{$letter->id}", ['letter_status' => 'draft'])->assertNotFound();
    }

    public function test_employee_cannot_change_letters_or_see_participant_links(): void
    {
        $execution = $this->saved();
        $letter = $execution->letters->sole();
        $this->actingAs($this->employee);

        $this->get("/executions/{$execution->id}?spf={$letter->id}")->assertOk()
            ->assertSeeText('Panitia Uji')->assertDontSee('https://contoh.test/peserta')->assertDontSee('Simpan SPF')->assertDontSee('/employees/');
        $this->put("/executions/{$execution->id}/letters/{$letter->id}", ['letter_status' => 'draft'])->assertForbidden();
        $this->get("/employees/{$this->employee->id}")->assertForbidden();
    }

    public function test_training_list_shows_and_finds_the_partner(): void
    {
        $execution = $this->saved();
        $this->partner->update(['name' => 'Dinas Uji']);

        $this->get('/trainings?q=dinas')->assertSeeInOrder(['DTA · Tema A', 'Dinas Uji']);
        $execution->letters()->delete();
        $this->get('/trainings')->assertSeeText('Mitra belum dipilih');
        $this->get('/trainings?q=dinas')->assertSee('Tidak ada pelatihan yang cocok');
    }

    public function test_registration_status_is_filtered_like_it_is_shown(): void
    {
        $execution = $this->saved();
        $training = $execution->trainings->sole();

        foreach (['2026-04-05' => 'pendaftaran', '2026-04-20' => 'akan_datang', '2026-05-10' => 'pendaftaran', '2026-05-12' => 'berjalan', '2026-05-16' => 'selesai'] as $day => $status) {
            $this->travelTo("{$day} 10:00");
            $this->assertSame($status, TrainingRecord::query()->findOrFail($training->id)->status()->value, $day);
            $this->get("/trainings?status={$status}")->assertSee('DTA · Tema A');
            $this->get('/trainings?status='.($status === 'pendaftaran' ? 'akan_datang' : 'pendaftaran'))->assertDontSee('DTA · Tema A');
        }

        $this->travelTo('2026-05-12 10:00');
        $this->get("/executions/{$execution->id}")->assertSeeText('Pendaftaran masih dibuka');
    }

    public function test_employee_detail_groups_committee_assignments_of_the_year(): void
    {
        $this->saved();
        $page = $this->get("/employees/{$this->employee->id}")->assertOk()
            ->assertSeeText('Kepanitiaan TA 2026')->assertSee($this->employee->maskedNip())->assertDontSee($this->employee->nip)
            ->assertSeeTextInOrder(['Akan datang', 'Politeknik Negeri Cilacap', 'Rencana: Draf', 'Berjalan', 'Belum ada penugasan', 'Selesai', 'Belum ada penugasan']);
        $page->assertSee("/employees/{$this->employee->id}/edit");

        $this->travelTo('2026-05-20');
        $this->get("/employees/{$this->employee->id}")->assertSeeTextInOrder(['Akan datang', 'Belum ada penugasan', 'Berjalan', 'Belum ada penugasan', 'Selesai', 'Politeknik Negeri Cilacap']);
    }

    public function test_partner_list_counts_executions_of_the_selected_year(): void
    {
        $this->saved();

        $this->get('/partners')->assertOk()->assertSeeText('Jumlah pelaksanaan TA 2026')->assertSee('<td class="nowrap">1</td>', false);
    }
}
