<?php

namespace Tests\Unit\Application\Partner;

use App\Application\Partner\SavePartner;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Domain\Audit\AuditEventType;
use App\Domain\Identity\Role;
use App\Domain\Partner\InvalidPartner;
use App\Domain\Shared\WorkRegion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryPartnerRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class PartnerUseCasesTest extends TestCase
{
    private InMemoryPartnerRepository $partners;

    private InMemoryAuditTrail $audit;

    private InMemoryUserAccountRepository $users;

    private SavePartner $save;

    private int $superAdmin;

    protected function setUp(): void
    {
        $this->partners = new InMemoryPartnerRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->users = new InMemoryUserAccountRepository;
        $this->superAdmin = $this->users->seed('999900000000000941', Role::SuperAdmin);
        $this->save = new SavePartner($this->partners, $this->users, $this->audit, new ImmediateTransaction);
    }

    public function test_registers_partner_and_records_audit(): void
    {
        $id = $this->save->handle($this->superAdmin, null, 'PT Maju Jaya', 'bali');

        $this->assertSame('PT Maju Jaya', $this->partners->partners[$id]->name);
        $this->assertSame(WorkRegion::Bali, $this->partners->partners[$id]->region);
        $this->assertCount(1, $this->audit->events);
        $this->assertSame(AuditEventType::PartnerCreated, $this->audit->events[0]->type);
        $this->assertSame($this->superAdmin, $this->audit->events[0]->actorId);
    }

    public function test_rejects_duplicate_after_normalization(): void
    {
        $this->save->handle($this->superAdmin, null, 'PT Maju Jaya', 'bali');

        $this->expectException(InvalidPartner::class);
        $this->expectExceptionMessage('PT Maju Jaya');
        $this->save->handle($this->superAdmin, null, 'pt. MAJU jaya', 'diy');
    }

    public function test_update_records_old_and_new_values_only_when_changed(): void
    {
        $id = $this->save->handle($this->superAdmin, null, 'PT Maju Jaya', 'bali');

        $this->assertSame($id, $this->save->handle($this->superAdmin, $id, 'PT Maju Jaya', 'bali'));
        $this->assertCount(1, $this->audit->events);

        $this->assertSame($id, $this->save->handle($this->superAdmin, $id, 'PT Maju Jaya Abadi', 'diy'));
        $event = $this->audit->events[1];
        $this->assertSame(AuditEventType::PartnerUpdated, $event->type);
        $this->assertSame('bali', $event->context['old_region']);
        $this->assertSame('diy', $event->context['new_region']);
    }

    #[DataProvider('invalidInput')]
    public function test_rejects_unknown_region_or_partner(?int $partnerId, string $region, string $field): void
    {
        try {
            $this->save->handle($this->superAdmin, $partnerId, 'Mitra', $region);
            $this->fail('Isian tidak valid seharusnya ditolak.');
        } catch (InvalidPartner $exception) {
            $this->assertSame($field, $exception->field());
        }

        $this->assertSame([], $this->audit->events);
    }

    /**
     * @return array<string, array{?int, string, string}>
     */
    public static function invalidInput(): array
    {
        return [
            'wilayah tidak dikenal' => [null, 'papua', 'work_region'],
            'mitra tidak ditemukan' => [99, 'diy', 'partner_name'],
        ];
    }

    public function test_only_active_super_admin_may_save(): void
    {
        $employee = $this->users->seed('999900000000000942');
        $inactive = $this->users->seed('999900000000000943', Role::SuperAdmin, active: false);

        foreach ([$employee, $inactive, 999] as $actorId) {
            try {
                $this->save->handle($actorId, null, 'Mitra Pegawai', 'diy');
                $this->fail('Pelaku tanpa hak seharusnya ditolak.');
            } catch (AccessDenied) {
            }
        }

        $this->assertSame([], $this->partners->partners);
    }
}
