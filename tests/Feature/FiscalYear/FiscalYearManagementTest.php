<?php

namespace Tests\Feature\FiscalYear;

use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\Academy;
use App\Domain\FiscalYear\FiscalYear;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Domain\FiscalYear\InvalidAcademy;
use App\Domain\FiscalYear\InvalidFiscalYear;
use App\Infrastructure\Persistence\EloquentAcademyRepository;
use App\Infrastructure\Persistence\EloquentFiscalYearRepository;
use App\Models\AcademyRecord;
use App\Models\FiscalYearRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

final class FiscalYearManagementTest extends TestCase
{
    use RefreshDatabase;

    private function year(int $year, bool $active = true): FiscalYearRecord
    {
        return FiscalYearRecord::query()->create([
            'year' => $year,
            'onboarding_threshold' => 90,
            'status' => $active ? FiscalYearStatus::Active : FiscalYearStatus::Preparation,
        ]);
    }

    private function academy(FiscalYearRecord $year, string $code): AcademyRecord
    {
        return AcademyRecord::query()->create(['fiscal_year_id' => $year->id, 'code' => $code]);
    }

    public function test_only_super_admin_manages_fiscal_years_and_academies(): void
    {
        $year = $this->year(2026);
        $academy = $this->academy($year, 'DTA');
        $this->actingAs(User::factory()->create());

        $this->get('/fiscal-years')->assertForbidden();
        $this->post('/fiscal-years', ['year' => 2027, 'onboarding_threshold' => 90])->assertForbidden();
        $this->put("/fiscal-years/{$year->id}", ['onboarding_threshold' => 80])->assertForbidden();
        $this->post("/fiscal-years/{$year->id}/activate")->assertForbidden();
        $this->post("/fiscal-years/{$year->id}/academies", ['code' => 'GTA'])->assertForbidden();
        $this->put("/academies/{$academy->id}", ['code' => 'X'])->assertForbidden();
        $this->post("/academies/{$academy->id}/deactivate")->assertForbidden();
        $this->delete("/academies/{$academy->id}")->assertForbidden();
        $this->get('/dashboard')->assertDontSee('Kelola tahun anggaran');

        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_first_year_starts_empty_and_later_years_copy_academies(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->get('/fiscal-years')->assertSee('Belum ada tahun anggaran. Tambahkan TA dan akademinya');
        $this->get('/fiscal-years?tambah=1')->assertSee('Tambahkan akademinya setelah tahun anggaran disimpan.')->assertDontSee('Salin akademi dari');

        $this->post('/fiscal-years', ['year' => 2026, 'onboarding_threshold' => 90])->assertSessionHasNoErrors();
        $first = FiscalYearRecord::query()->sole();
        $this->assertSame(FiscalYearStatus::Preparation, $first->status);
        $this->post("/fiscal-years/{$first->id}/academies", ['code' => 'DTA', 'name' => ''])->assertSessionHasNoErrors();
        $this->post("/fiscal-years/{$first->id}/activate")->assertSessionHasNoErrors();

        $this->get('/fiscal-years?tambah=1')->assertSee('Terisi dari TA 2026 dan dapat diubah.')->assertSee('TA 2026: DTA');
        $this->post('/fiscal-years', ['year' => 2027, 'onboarding_threshold' => 85, 'copy_from' => $first->id])->assertSessionHasNoErrors();
        $second = FiscalYearRecord::query()->where('year', 2027)->sole();
        $this->assertSame(['DTA'], $second->academies()->pluck('code')->all());
        $this->get("/fiscal-years?ta={$second->id}")->assertSee('Aktifkan TA 2027')->assertSee('15 Desember 2027')->assertSee('Belum diisi');
    }

    public function test_duplicate_year_reopens_the_panel_with_the_reason(): void
    {
        $this->year(2026);
        $this->actingAs(User::factory()->superAdmin()->create())->from('/fiscal-years?tambah=1');

        $this->followingRedirects()->post('/fiscal-years', ['year' => 2026, 'onboarding_threshold' => 90])
            ->assertSee('<dialog', false)
            ->assertSee('TA 2026 sudah ada.');
    }

    public function test_academy_can_be_changed_deactivated_restored_and_deleted(): void
    {
        $year = $this->year(2026);
        $academy = $this->academy($year, 'DTA');
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->get("/fiscal-years?ta={$year->id}&ubah-akademi={$academy->id}")->assertSee('Ubah akademi')->assertSee('value="DTA"', false);
        $this->put("/academies/{$academy->id}", ['code' => 'DTA', 'name' => 'Nama Uji'])->assertSessionHasNoErrors();
        $this->post("/academies/{$academy->id}/deactivate")->assertSessionHasNoErrors();
        $this->assertFalse($academy->refresh()->is_active);
        $this->post("/academies/{$academy->id}/activate")->assertSessionHasNoErrors();
        $this->assertTrue($academy->refresh()->is_active);
        $this->put("/fiscal-years/{$year->id}", ['onboarding_threshold' => 75])->assertSessionHasNoErrors();
        $this->assertSame(75, $year->refresh()->onboarding_threshold);

        $this->delete("/academies/{$academy->id}")->assertSessionHasNoErrors();
        $this->assertModelMissing($academy);
        $this->assertDatabaseHas('audit_logs', ['event_type' => AuditEventType::AcademyDeleted->value]);
    }

    public function test_selected_year_defaults_to_the_running_active_year_and_is_remembered(): void
    {
        $this->travelTo('2027-01-04');
        $old = $this->year(2026);
        $next = $this->year(2027, active: false);
        $this->actingAs(User::factory()->create());

        $this->assertTopbarYear('TA 2026');
        $next->update(['status' => FiscalYearStatus::Active]);
        $this->assertTopbarYear('TA 2027');

        $this->from('/dashboard')->post('/fiscal-year/selected', ['fiscal_year_id' => $old->id])->assertRedirect('/dashboard');
        $this->assertTopbarYear('TA 2026');
        $this->post('/fiscal-year/selected', ['fiscal_year_id' => 999])->assertNotFound();
    }

    public function test_scheduled_command_prepares_the_next_year_once(): void
    {
        $this->academy($this->year(2026), 'DTA');

        $this->travelTo('2026-12-14 00:10');
        $this->assertStringContainsString('Tidak ada tahun anggaran', $this->prepare());
        $this->travelTo('2026-12-15 00:10');
        $this->assertStringContainsString('TA 2027 dibuat', $this->prepare());
        $this->prepare();

        $created = FiscalYearRecord::query()->where('year', 2027)->sole();
        $this->assertTrue($created->created_automatically);
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get("/fiscal-years?ta={$created->id}")
            ->assertSee('Dibuat otomatis pada 15 Desember 2026. Akademi disalin dari TA 2026.');
    }

    public function test_command_is_scheduled_daily(): void
    {
        Artisan::call('schedule:list');
        $this->assertStringContainsString('simapel:fiscal-year:prepare', Artisan::output());
    }

    public function test_repositories_map_unique_races_to_business_errors(): void
    {
        $user = User::factory()->create();
        $year = $this->year(2026);
        $this->academy($year, 'DTA');
        $other = $this->academy($year, 'GTA');
        $academies = app(EloquentAcademyRepository::class);

        $attempts = [
            [InvalidFiscalYear::class, fn () => app(EloquentFiscalYearRepository::class)->insert(new FiscalYear(null, 2026, 90), $user->id)],
            [InvalidAcademy::class, fn () => $academies->insert(new Academy(null, $year->id, 'DTA'), $user->id)],
            [InvalidAcademy::class, fn () => $academies->update(new Academy($other->id, $year->id, 'DTA'), $user->id)],
        ];

        foreach ($attempts as [$expected, $attempt]) {
            try {
                $attempt();
                $this->fail('Data ganda seharusnya ditolak.');
            } catch (InvalidFiscalYear|InvalidAcademy $exception) {
                $this->assertInstanceOf($expected, $exception);
            }
        }
    }

    private function prepare(): string
    {
        $this->assertSame(0, Artisan::call('simapel:fiscal-year:prepare'));

        return Artisan::output();
    }

    private function assertTopbarYear(string $label): void
    {
        $this->get('/dashboard')->assertSee('Tahun anggaran: </span>'.$label, false);
    }
}
