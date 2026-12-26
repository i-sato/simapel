<?php

namespace Tests\Feature\Accountability;

use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\PlanStatus;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Models\AcademyRecord;
use App\Models\AuditLog;
use App\Models\EvidenceRecord;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\StandardEvidenceRecord;
use App\Models\TrainingRecord;
use App\Models\User;
use App\View\TrainingFormRow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Themes;
use Tests\TestCase;

final class AccountabilityTest extends TestCase
{
    use RefreshDatabase;

    private AcademyRecord $dta;

    private User $admin;

    private User $mainAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-05-05 09:00');
        $year = FiscalYearRecord::query()->create(['year' => 2026, 'status' => FiscalYearStatus::Active]);
        $this->dta = AcademyRecord::query()->create(['fiscal_year_id' => $year->id, 'code' => 'DTA']);
        $this->mainAdmin = User::factory()->create();
        $this->admin = User::factory()->superAdmin()->create();
        $this->actingAs($this->admin);
    }

    /**
     * @param  array<string, mixed>  $training
     */
    private function saved(string $mode = 'luring', array $training = []): ExecutionRecord
    {
        $this->post('/executions', [
            'action' => 'draft', 'delivery_mode' => $mode, 'region' => 'jawa_tengah', 'location' => 'Kab. Jepara', 'location_batch' => '',
            'period_start' => '2026-05-11', 'period_end' => '2026-05-15',
            'trainings' => [[
                ...TrainingFormRow::blank(), 'academy_id' => $this->dta->id, 'theme_id' => Themes::id('Tema A'), 'level' => 'dasar', 'starts_on' => '2026-05-11', 'ends_on' => '2026-05-15',
                'participant_list_url' => 'https://contoh.test/peserta', 'admin_ids' => [(string) $this->mainAdmin->id], ...$training,
            ]],
        ])->assertSessionHasNoErrors();

        return ExecutionRecord::query()->latest('id')->firstOrFail();
    }

    private function evidence(ExecutionRecord $execution, string $name): EvidenceRecord
    {
        return EvidenceRecord::query()->where('execution_id', $execution->id)->where('name', $name)->sole();
    }

    public function test_new_execution_starts_with_the_standard_list_and_names_what_is_missing(): void
    {
        $onsite = $this->saved();
        $this->get("/executions/{$onsite->id}")->assertOk()
            ->assertSeeText('0 dari 7 lengkap. Belum ada: ST Panitia, Bukti katering, Bukti penginapan, Silabus, BA Peserta, SK Peserta, ST Peserta.')
            ->assertSeeText('Tidak dihitung karena mitra belum dipilih')->assertSeeText('Diisi setelah pelatihan selesai')->assertDontSeeText('Khusus pelatihan ini');
        $this->get('/trainings')->assertOk()->assertSeeText('0 dari 7 lengkap');

        $second = $onsite->trainings()->sole()->replicate();
        $second->save();
        $this->get("/executions/{$onsite->id}")->assertSeeTextInOrder(['Berlaku untuk semua pelatihan di pelaksanaan ini', 'ST Panitia', 'Khusus pelatihan ini', 'Silabus']);
        $second->delete();

        $selfPaced = $this->saved('mandiri');
        $this->assertSame(0, EvidenceRecord::query()->where('execution_id', $selfPaced->id)->whereIn('kind', ['katering', 'penginapan'])->count());

        $this->travelTo('2026-05-20 09:00');
        $this->get("/executions/{$onsite->id}")->assertSeeText('0 dari 8 lengkap')->assertSeeText('ST Peserta, Laporan.');
    }

    public function test_evidence_is_filled_out_of_order_waived_and_restored(): void
    {
        $execution = $this->saved();
        $training = $execution->trainings->sole();
        $decree = $this->evidence($execution, 'SK Peserta');
        $lodging = $this->evidence($execution, 'Bukti penginapan');
        $page = "/executions/{$execution->id}?pelatihan={$training->id}";

        $this->get("{$page}&panel=ubah-bukti&bukti={$decree->id}")->assertOk()->assertSee('id="bukti-panel-heading"', false);
        $this->put("/evidences/{$decree->id}", ['training_id' => $training->id, 'name' => 'SK Peserta', 'url' => 'https://contoh.test/sk', 'document_date' => '2026-05-04'])->assertRedirect($page);
        $this->get("{$page}&panel=tidak-berlaku&bukti={$lodging->id}")->assertOk()->assertSee('id="tidak-berlaku-heading"', false);
        $this->post("/evidences/{$lodging->id}/waive", ['training_id' => $training->id, 'reason' => ''])->assertSessionHasErrors('reason');
        $this->post("/evidences/{$lodging->id}/waive", ['training_id' => $training->id, 'reason' => 'Peserta tidak menginap'])->assertRedirect($page);

        $this->get($page)->assertSeeText('SK Peserta sudah ada, BA Peserta belum ada.')->assertSeeText('1 dari 6 lengkap')->assertSeeText('Alasan: Peserta tidak menginap')->assertSee('https://contoh.test/sk');
        $this->post("/evidences/{$lodging->id}/restore", ['training_id' => $training->id])->assertRedirect($page);
        $this->get($page)->assertSeeText('1 dari 7 lengkap');
        $this->assertSame(0, AuditLog::query()->where('description', 'like', '%contoh.test%')->orWhere('description', 'like', '%menginap%')->count());
    }

    public function test_custom_evidence_is_added_changed_and_deleted_but_standard_evidence_stays(): void
    {
        $execution = $this->saved();
        $training = $execution->trainings->sole();
        $page = "/executions/{$execution->id}?pelatihan={$training->id}";
        $new = ['training_id' => $training->id, 'scope' => 'pelaksanaan', 'kind' => 'lainnya', 'name' => 'Bukti transportasi', 'required' => '0', 'url' => '', 'document_date' => ''];

        $this->get("{$page}&panel=tambah-bukti")->assertOk()->assertSee('name="scope"', false);
        $this->post("/executions/{$execution->id}/evidences", [...$new, 'url' => 'http://contoh.test'])->assertSessionHasErrors('url');
        $this->post("/executions/{$execution->id}/evidences", $new)->assertRedirect($page);
        $custom = $this->evidence($execution, 'Bukti transportasi');
        $this->assertNull($custom->training_id);
        $this->assertSame(EvidenceRequirement::Optional, $custom->requirement);

        $this->put("/evidences/{$custom->id}", [...$new, 'name' => 'Bukti transportasi peserta', 'required' => '1'])->assertRedirect($page);
        $this->get("{$page}&panel=hapus-bukti&bukti={$custom->id}")->assertOk()->assertSeeText('Hapus Bukti transportasi peserta?');
        $this->delete("/evidences/{$custom->id}", ['training_id' => $training->id])->assertRedirect($page);
        $this->assertModelMissing($custom);

        $standard = $this->evidence($execution, 'BA Peserta');
        $this->get("{$page}&panel=hapus-bukti&bukti={$standard->id}")->assertOk()->assertDontSee('id="hapus-bukti-heading"', false);
        $this->delete("/evidences/{$standard->id}")->assertSessionHasErrors('evidence');
        $this->assertModelExists($standard);
    }

    public function test_evidence_links_are_hidden_from_employees_who_do_not_administer_the_training(): void
    {
        $execution = $this->saved();
        $minutes = $this->evidence($execution, 'BA Peserta');
        $this->put("/evidences/{$minutes->id}", ['name' => 'BA Peserta', 'url' => 'https://contoh.test/ba'])->assertSessionHasNoErrors();
        $page = "/executions/{$execution->id}";

        $this->actingAs($this->mainAdmin)->get($page)->assertOk()->assertSee('https://contoh.test/ba')->assertSeeText('Buka daftar peserta')->assertDontSeeText('Tambah bukti');
        $this->actingAs(User::factory()->create())->get("{$page}?panel=tambah-bukti")->assertOk()
            ->assertSeeText('BA Peserta')->assertDontSee('https://contoh.test/ba')->assertDontSeeText('Buka daftar peserta')->assertDontSee('id="bukti-panel-heading"', false);
        $this->put("/evidences/{$minutes->id}", ['name' => 'BA'])->assertForbidden();
        $this->post("/executions/{$execution->id}/evidences", [])->assertForbidden();
        $this->delete($page)->assertForbidden();
        $this->get('/standard-evidences')->assertForbidden();
    }

    public function test_opening_the_participant_list_is_limited_and_recorded(): void
    {
        $execution = $this->saved();
        $training = $execution->trainings->sole();
        $url = "/executions/{$execution->id}/trainings/{$training->id}/participant-list";

        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->assertOpened(0);
        $this->actingAs($this->mainAdmin)->get($url)->assertRedirect('https://contoh.test/peserta');
        $this->actingAs($this->admin)->get($url)->assertRedirect('https://contoh.test/peserta');
        $this->assertOpened(2);

        $page = "/executions/{$execution->id}?pelatihan={$training->id}";
        $this->get("{$page}&panel=daftar-peserta")->assertOk()->assertSee('value="https://contoh.test/peserta"', false);
        $this->put("/executions/{$execution->id}/trainings/{$training->id}/links/daftar-peserta", ['url' => ''])->assertRedirect($page);
        $this->get($url)->assertRedirect($page)->assertSessionHas('warning');
        $this->assertOpened(2);

        $other = $this->saved();
        $this->get("/executions/{$other->id}/trainings/{$training->id}/participant-list")->assertNotFound();
    }

    private function assertOpened(int $times): void
    {
        $this->assertSame($times, AuditLog::query()->where('event_type', AuditEventType::ParticipantListOpened->value)->count());
    }

    public function test_syllabus_link_is_filled_from_the_detail_page(): void
    {
        $execution = $this->saved();
        $training = $execution->trainings->sole();
        $page = "/executions/{$execution->id}?pelatihan={$training->id}";

        $this->get("{$page}&panel=silabus")->assertOk()->assertSeeText('Tautan silabus');
        $this->put("/executions/{$execution->id}/trainings/{$training->id}/links/silabus", ['url' => 'https://contoh.test/silabus'])->assertRedirect($page);
        $this->get($page)->assertSee('https://contoh.test/silabus')->assertSeeText('1 dari 7 lengkap');
    }

    public function test_only_a_draft_is_deleted_with_everything_inside(): void
    {
        $execution = $this->saved();
        $this->get("/executions/{$execution->id}?panel=hapus")->assertOk()->assertSeeText('Hapus draf Kab. Jepara?');

        $execution->update(['plan_status' => PlanStatus::Submitted]);
        $this->get("/executions/{$execution->id}?panel=hapus")->assertOk()->assertDontSeeText('Hapus draf Kab. Jepara?');
        $this->delete("/executions/{$execution->id}")->assertSessionHasErrors('plan');
        $this->assertModelExists($execution);

        $execution->update(['plan_status' => PlanStatus::Draft]);
        $this->delete("/executions/{$execution->id}")->assertRedirect('/trainings');
        $this->assertModelMissing($execution);
        $this->assertSame([0, 0], [TrainingRecord::query()->count(), EvidenceRecord::query()->count()]);
        $this->assertSame(1, AuditLog::query()->where('event_type', AuditEventType::ExecutionDeleted->value)->count());
    }

    public function test_second_wave_opening_is_noted_while_the_training_is_upcoming(): void
    {
        $waves = [['opens_on' => '2026-04-01', 'closes_on' => '2026-04-10', 'url' => ''], ['opens_on' => '2026-05-07', 'closes_on' => '2026-05-09', 'url' => '']];
        $execution = $this->saved(training: ['waves' => $waves]);

        $this->get("/executions/{$execution->id}")->assertSeeText('Akan datang')->assertSeeText('Gelombang 2 dibuka 7 Mei 2026');
        $this->get('/trainings')->assertSeeText('Gelombang 2 dibuka 7 Mei 2026');
    }

    public function test_standard_list_changes_apply_to_new_executions_only(): void
    {
        $before = $this->saved();
        $catering = StandardEvidenceRecord::query()->where('name', 'Bukti katering')->sole();

        $this->get("/standard-evidences?ubah={$catering->id}")->assertOk()->assertSeeText('Ubah bukti standar')->assertSee('value="Bukti katering"', false);
        $this->put("/standard-evidences/{$catering->id}", ['name' => 'Bukti konsumsi', 'kind' => 'katering', 'onsite' => 'wajib', 'remote' => '', 'position' => '2'])->assertRedirect('/standard-evidences');
        $this->get('/standard-evidences?tambah=1')->assertOk()->assertSeeText('Tambah bukti standar');
        $this->post('/standard-evidences', ['name' => 'Foto kegiatan', 'kind' => 'lainnya', 'scope' => 'pelatihan', 'onsite' => 'opsional', 'remote' => '', 'position' => '8'])->assertRedirect('/standard-evidences');
        $this->post('/standard-evidences', ['name' => 'foto kegiatan', 'kind' => 'lainnya', 'scope' => 'pelatihan', 'position' => '9'])->assertSessionHasErrors('name');
        $after = $this->saved();

        $names = fn (ExecutionRecord $execution): array => EvidenceRecord::query()->where('execution_id', $execution->id)->whereIn('name', ['Bukti katering', 'Bukti konsumsi', 'Foto kegiatan'])->orderBy('name')->pluck('name')->all();
        $this->assertSame(['Bukti katering'], $names($before));
        $this->assertSame(['Bukti konsumsi', 'Foto kegiatan'], $names($after));
    }
}
