<?php

namespace Tests\Feature\Admin;

use App\Domain\Audit\AuditEventType;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuditLogPageTest extends TestCase
{
    use RefreshDatabase;

    private function entry(string $when, AuditEventType $type, string $description, ?int $actorId = null): void
    {
        AuditLog::query()->create(['occurred_at' => $when, 'event_type' => $type, 'description' => $description, 'actor_user_id' => $actorId, 'ip_address' => '192.0.2.10', 'channel' => 'web']);
    }

    public function test_super_admin_filters_by_date_and_action(): void
    {
        $admin = User::factory()->superAdmin()->create(['name' => 'Admin Uji']);
        $this->entry('2026-05-04 23:30', AuditEventType::PartnerCreated, 'Catatan lama', $admin->id);
        $this->entry('2026-05-05 08:00', AuditEventType::FiscalYearCreated, 'Catatan sistem');
        $this->actingAs($admin);

        $this->get('/audit-logs')->assertSeeInOrder(['Catatan sistem', 'Catatan lama'])->assertSee('Sistem')->assertSee('Admin Uji')->assertDontSee('192.0.2.10');
        $this->get('/audit-logs?dari=2026-05-04&sampai=2026-05-04')->assertSee('Catatan lama')->assertDontSee('Catatan sistem');
        $this->get('/audit-logs?aksi=fiscal_year.created')->assertSee('Catatan sistem')->assertDontSee('Catatan lama');
        $this->get('/audit-logs?dari=2026-06-01')->assertSee('Tidak ada catatan yang cocok');
        $this->get('/audit-logs?dari=rusak&aksi=rusak')->assertOk()->assertSee('Catatan lama');
    }

    public function test_employee_cannot_open_the_audit_log(): void
    {
        $this->actingAs(User::factory()->create())->get('/audit-logs')->assertForbidden();
    }
}
