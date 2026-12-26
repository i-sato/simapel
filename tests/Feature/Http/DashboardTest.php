<?php

namespace Tests\Feature\Http;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\PlanStatus;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Domain\Identity\Role;
use App\Domain\Shared\WorkRegion;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\PartnerRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_account_summary_with_masked_nip_only(): void
    {
        $user = User::factory()->role(Role::Pegawai)->create(['nip' => '999900000000004321', 'name' => 'Ratna Uji']);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ratna Uji')
            ->assertSee('9999**********4321')
            ->assertDontSee('999900000000004321')
            ->assertSee('Pegawai');
    }

    public function test_super_admin_sees_setup_steps_that_follow_the_data(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)->get('/dashboard')->assertSee('Tambah mitra')->assertSee('Tambah pegawai')->assertDontSee('>Selesai<', false);

        PartnerRecord::query()->create(['name' => 'PT Maju Jaya', 'normalized_name' => 'pt maju jaya', 'region' => WorkRegion::Diy]);
        User::factory()->create();

        $this->assertSame(2, substr_count((string) $this->get('/dashboard')->getContent(), '>Selesai<'));

        $year = FiscalYearRecord::query()->create(['year' => now()->year, 'onboarding_threshold' => 90, 'status' => FiscalYearStatus::Active]);
        $year->academies()->create(['code' => 'GTA']);
        $this->assertSame(3, substr_count((string) $this->get('/dashboard')->getContent(), '>Selesai<'));

        ExecutionRecord::query()->create(['fiscal_year_id' => $year->id, 'location' => 'Kab. Uji', 'delivery_mode' => DeliveryMode::Onsite, 'plan_status' => PlanStatus::Draft]);
        $this->get('/dashboard')->assertDontSee('Mulai dari pelaksanaan pertama');
    }

    public function test_inactive_current_year_is_flagged_until_activated(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());
        $year = FiscalYearRecord::query()->create(['year' => now()->year, 'onboarding_threshold' => 90, 'status' => FiscalYearStatus::Preparation]);

        $this->get('/dashboard')->assertSee($year->label().' belum aktif.');
        $year->update(['status' => FiscalYearStatus::Active]);
        $this->get('/dashboard')->assertDontSee('belum aktif.');
    }

    public function test_employee_does_not_see_setup_steps(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->assertDontSee('Mulai dari pelaksanaan pertama');
    }

    public function test_layout_renders_navigation_with_active_item(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertSee('Kerja harian')
            ->assertSee('aria-current="page"', false)
            ->assertSee('Keamanan akun')
            ->assertSee('Lewati ke konten utama');
    }

    public function test_static_assets_are_versioned(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertSee('css/simapel.css?v=', false)
            ->assertSee('js/simapel.js?v=', false);
    }
}
