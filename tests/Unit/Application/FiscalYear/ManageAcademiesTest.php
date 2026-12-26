<?php

namespace Tests\Unit\Application\FiscalYear;

use App\Application\FiscalYear\ManageAcademies;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\InvalidAcademy;
use App\Domain\Identity\Role;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAcademyRepository;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryFiscalYearRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class ManageAcademiesTest extends TestCase
{
    private InMemoryAcademyRepository $academies;

    private InMemoryAuditTrail $audit;

    private InMemoryUserAccountRepository $users;

    private ManageAcademies $manage;

    private int $superAdmin;

    private int $fiscalYear;

    protected function setUp(): void
    {
        $fiscalYears = new InMemoryFiscalYearRepository;
        $this->fiscalYear = $fiscalYears->seed(2026);
        $this->academies = new InMemoryAcademyRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->users = new InMemoryUserAccountRepository;
        $this->superAdmin = $this->users->seed('999900000000000941', Role::SuperAdmin);
        $this->manage = new ManageAcademies(new SuperAdminGuard($this->users), $fiscalYears, $this->academies, $this->audit, new ImmediateTransaction);
    }

    public function test_adds_describes_deactivates_and_removes_with_audit(): void
    {
        $id = $this->manage->add($this->superAdmin, $this->fiscalYear, ' DTA ', '', ' ');
        $this->assertSame('DTA', $this->academies->academies[$id]->code);
        $this->assertNull($this->academies->academies[$id]->name);
        $this->assertNull($this->academies->academies[$id]->onboardingCriterion);

        $this->manage->describe($this->superAdmin, $id, 'DTA', 'Nama Lengkap Uji', ' Minimal 90% modul ');
        $this->manage->describe($this->superAdmin, $id, 'DTA', 'Nama Lengkap Uji', ' Minimal 90% modul ');
        $this->manage->setActive($this->superAdmin, $id, false);
        $this->assertFalse($this->academies->academies[$id]->isActive);
        $this->assertSame('Nama Lengkap Uji', $this->academies->academies[$id]->name);
        $this->assertSame('Minimal 90% modul', $this->academies->academies[$id]->onboardingCriterion);

        $this->manage->remove($this->superAdmin, $id);
        $this->assertSame([], $this->academies->academies);
        $this->assertSame(
            [AuditEventType::AcademyCreated, AuditEventType::AcademyUpdated, AuditEventType::AcademyUpdated, AuditEventType::AcademyDeleted],
            array_column($this->audit->events, 'type'),
        );
    }

    public function test_code_is_unique_within_a_fiscal_year_regardless_of_case(): void
    {
        $this->academies->seed($this->fiscalYear, 'DTA');
        $other = $this->academies->seed($this->fiscalYear, 'GTA');

        $this->assertRejected('code', fn () => $this->manage->add($this->superAdmin, $this->fiscalYear, 'dta', null, null));
        $this->assertRejected('code', fn () => $this->manage->describe($this->superAdmin, $other, 'dta', null, null));
    }

    public function test_used_academy_can_only_be_deactivated(): void
    {
        $id = $this->academies->seed($this->fiscalYear, 'DTA');
        $this->academies->usage[$id] = 1;

        $this->assertRejected('academy', fn () => $this->manage->remove($this->superAdmin, $id));
        $this->manage->setActive($this->superAdmin, $id, false);
        $this->assertFalse($this->academies->academies[$id]->isActive);
    }

    public function test_rejects_invalid_or_unknown_targets(): void
    {
        $this->assertRejected('code', fn () => $this->manage->add($this->superAdmin, 99, 'DTA', null, null));
        $this->assertRejected('code', fn () => $this->manage->add($this->superAdmin, $this->fiscalYear, ' ', null, null));
        $this->assertRejected('code', fn () => $this->manage->add($this->superAdmin, $this->fiscalYear, str_repeat('A', 21), null, null));
        $this->assertRejected('name', fn () => $this->manage->add($this->superAdmin, $this->fiscalYear, 'DTA', str_repeat('a', 151), null));
        $this->assertRejected('onboarding_criterion', fn () => $this->manage->add($this->superAdmin, $this->fiscalYear, 'DTA', null, str_repeat('a', 101)));
        $this->assertRejected('academy', fn () => $this->manage->setActive($this->superAdmin, 99, true));
    }

    public function test_employee_cannot_manage_academies(): void
    {
        $this->expectException(AccessDenied::class);
        $this->manage->add($this->users->seed('999900000000000942'), $this->fiscalYear, 'DTA', null, null);
    }

    private function assertRejected(string $field, callable $action): void
    {
        try {
            $action();
            $this->fail('Perubahan seharusnya ditolak.');
        } catch (InvalidAcademy $exception) {
            $this->assertSame($field, $exception->field());
        }
    }
}
