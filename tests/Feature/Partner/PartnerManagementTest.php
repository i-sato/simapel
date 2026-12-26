<?php

namespace Tests\Feature\Partner;

use App\Application\Shared\Exceptions\AccessDenied;
use App\Domain\Audit\AuditEventType;
use App\Domain\Partner\InvalidPartner;
use App\Domain\Partner\Partner;
use App\Domain\Shared\WorkRegion;
use App\Infrastructure\Persistence\EloquentPartnerRepository;
use App\Models\PartnerRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

final class PartnerManagementTest extends TestCase
{
    use RefreshDatabase;

    private function partner(string $name = 'PT Maju Jaya'): PartnerRecord
    {
        return PartnerRecord::query()->create(['name' => $name, 'normalized_name' => Partner::normalize($name), 'region' => WorkRegion::Bali]);
    }

    public function test_employee_sees_partners_but_cannot_manage_them(): void
    {
        $partner = $this->partner();
        $this->actingAs(User::factory()->create());

        $this->get('/partners')->assertOk()->assertSee('PT Maju Jaya')->assertSee('Bali')->assertDontSee('Tambah mitra');
        $this->post('/partners', ['partner_name' => 'Mitra Baru', 'work_region' => 'diy'])->assertForbidden();
        $this->put("/partners/{$partner->id}", ['partner_name' => 'Diubah', 'work_region' => 'diy'])->assertForbidden();

        $this->assertSame('PT Maju Jaya', $partner->refresh()->name);
        $this->assertSame(1, PartnerRecord::query()->count());
    }

    public function test_super_admin_registers_and_updates_partner(): void
    {
        $admin = User::factory()->superAdmin()->create();
        $this->actingAs($admin)->from('/partners');

        $this->post('/partners', ['partner_name' => 'Mitra Baru', 'work_region' => 'diy'])->assertSessionHasNoErrors()->assertRedirect('/partners');
        $partner = PartnerRecord::query()->sole();
        $this->assertDatabaseHas('audit_logs', ['event_type' => AuditEventType::PartnerCreated->value, 'subject_id' => $partner->id, 'actor_user_id' => $admin->id]);

        $this->get("/partners?ubah={$partner->id}")->assertOk()->assertSee('Simpan');
        $this->put("/partners/{$partner->id}", ['partner_name' => 'Mitra Baru Jateng', 'work_region' => 'jawa_tengah'])->assertSessionHasNoErrors();
        $this->assertSame(WorkRegion::JawaTengah, $partner->refresh()->region);
    }

    public function test_duplicate_and_invalid_input_are_reported_on_their_fields(): void
    {
        $this->partner();
        $this->actingAs(User::factory()->superAdmin()->create())->from('/partners');

        $this->post('/partners', ['partner_name' => 'pt   MAJU jaya', 'work_region' => 'bali'])->assertSessionHasErrors('partner_name');
        $this->post('/partners', ['partner_name' => 'Mitra', 'work_region' => 'papua'])->assertSessionHasErrors('work_region');
        $this->assertSame(1, PartnerRecord::query()->count());
    }

    public function test_empty_states_distinguish_no_data_from_no_match(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)->get('/partners')->assertSee('Mitra diperlukan sebagai penerima SPF');
        $this->actingAs(User::factory()->create())->get('/partners')->assertSee('Mitra didaftarkan oleh Super Admin');

        $this->partner();
        $this->get('/partners?q=tidakada')->assertSee('Tidak ada mitra yang cocok')->assertDontSee('PT Maju Jaya');
    }

    public function test_region_filter_limits_the_list_and_survives_paging_links(): void
    {
        $this->partner('Mitra Bali');
        PartnerRecord::query()->create(['name' => 'Mitra Jogja', 'normalized_name' => 'mitra jogja', 'region' => WorkRegion::Diy]);
        $this->actingAs(User::factory()->superAdmin()->create());

        $this->get('/partners?wilayah=diy')->assertSee('Mitra Jogja')->assertDontSee('Mitra Bali')->assertSee('wilayah=diy&amp;tambah=1', false);
        $this->get('/partners?wilayah=papua')->assertOk()->assertSee('Mitra Jogja')->assertSee('Mitra Bali');
    }

    public function test_side_panel_opens_only_for_super_admin(): void
    {
        $partner = $this->partner();

        $this->actingAs(User::factory()->superAdmin()->create());
        $this->get('/partners')->assertDontSee('data-close-url', false);
        $this->get('/partners?tambah=1')->assertSee('data-close-url', false)->assertSee('Simpan mitra');
        $this->get("/partners?ubah={$partner->id}")->assertSee('Ubah mitra')->assertSee('value="PT Maju Jaya"', false);
        $this->get('/partners?ubah=999999')->assertOk()->assertDontSee('data-close-url', false);

        $this->actingAs(User::factory()->create());
        $this->get('/partners?tambah=1')->assertDontSee('data-close-url', false);
        $this->get("/partners?ubah={$partner->id}")->assertDontSee('data-close-url', false);
    }

    public function test_validation_errors_reopen_the_panel_with_the_typed_value(): void
    {
        $this->partner();
        $this->actingAs(User::factory()->superAdmin()->create())->from('/partners?tambah=1');

        $this->followingRedirects()->post('/partners', ['partner_name' => 'PT MAJU JAYA', 'work_region' => 'bali'])
            ->assertSee('data-close-url', false)
            ->assertSee('value="PT MAJU JAYA"', false)
            ->assertSee('sudah terdaftar');
    }

    public function test_repository_maps_unique_name_race_to_business_error(): void
    {
        $user = User::factory()->create();
        $this->partner();
        $other = $this->partner('Mitra Lain');
        $repository = app(EloquentPartnerRepository::class);

        try {
            $repository->insert(new Partner(null, 'PT Maju Jaya', WorkRegion::Diy), $user->id);
            $this->fail('Nama ganda seharusnya ditolak.');
        } catch (InvalidPartner $exception) {
            $this->assertSame('partner_name', $exception->field());
        }

        $this->expectException(InvalidPartner::class);
        $repository->update(new Partner($other->id, 'PT Maju Jaya', WorkRegion::Diy), $user->id);
    }

    public function test_access_denied_by_use_case_is_rendered_as_forbidden(): void
    {
        Route::get('/uji-akses-ditolak', fn () => throw new AccessDenied);

        $this->get('/uji-akses-ditolak')->assertForbidden();
    }
}
