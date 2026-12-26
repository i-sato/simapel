<?php

namespace Tests\Unit\Application\Performance;

use App\Application\Performance\ManageIndicators;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Identity\Role;
use App\Domain\Performance\IndicatorUnit;
use App\Domain\Performance\InvalidIndicator;
use App\Domain\Performance\PerformanceIndicator;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAcademyRepository;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryIndicatorRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class ManageIndicatorsTest extends TestCase
{
    private const YEAR = 1;

    private InMemoryIndicatorRepository $indicators;

    private InMemoryAcademyRepository $academies;

    private InMemoryAuditTrail $audit;

    private ManageIndicators $manage;

    private int $superAdmin;

    private int $employee;

    protected function setUp(): void
    {
        $users = new InMemoryUserAccountRepository;
        $this->superAdmin = $users->seed('999900000000000941', Role::SuperAdmin);
        $this->employee = $users->seed('999900000000000944', Role::Pegawai);
        $this->indicators = new InMemoryIndicatorRepository;
        $this->academies = new InMemoryAcademyRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->manage = new ManageIndicators(new SuperAdminGuard($users), $this->indicators, $this->academies, $this->audit, new ImmediateTransaction);
    }

    private function indicator(string $name, ?int $academyId = null, ?int $id = null, ?float $realization = null): PerformanceIndicator
    {
        return new PerformanceIndicator($id, self::YEAR, $academyId, $name, IndicatorUnit::People, 200, $realization, new DateTimeImmutable('2026-06-30'));
    }

    private function assertRejected(string $field, callable $action): void
    {
        try {
            $action();
            $this->fail('Indikator seharusnya ditolak.');
        } catch (InvalidIndicator $invalid) {
            $this->assertSame($field, $invalid->field());
        }
    }

    public function test_indicator_is_added_changed_and_removed_with_an_audit_trail(): void
    {
        $this->manage->save($this->superAdmin, $this->indicator('Indikator uji'));
        $this->manage->save($this->superAdmin, $this->indicator('Indikator uji', id: 1));
        $this->manage->save($this->superAdmin, $this->indicator('Indikator uji', id: 1, realization: 0));
        $this->assertSame(0.0, $this->indicators->indicators[1]->realization);

        $this->manage->remove($this->superAdmin, 1);
        $this->assertSame([], $this->indicators->indicators);
        $this->assertSame(
            [AuditEventType::IndicatorCreated, AuditEventType::IndicatorUpdated, AuditEventType::IndicatorDeleted],
            array_column($this->audit->events, 'type'),
        );
    }

    public function test_same_name_is_allowed_only_for_another_academy(): void
    {
        $academy = $this->academies->seed(self::YEAR, 'GTA');
        $this->manage->save($this->superAdmin, $this->indicator('Indikator uji'));
        $this->manage->save($this->superAdmin, $this->indicator('Indikator uji', $academy));

        $this->assertRejected('name', fn () => $this->manage->save($this->superAdmin, $this->indicator('indikator  UJI')));
        $this->assertCount(2, $this->indicators->indicators);
    }

    public function test_academy_must_be_active_in_the_same_year_unless_already_used(): void
    {
        $active = $this->academies->seed(self::YEAR, 'GTA');
        $this->manage->save($this->superAdmin, $this->indicator('Lama', $active));
        $this->academies->academies[$active] = $this->academies->academies[$active]->withActive(false);

        $this->manage->save($this->superAdmin, $this->indicator('Lama diubah', $active, 1));
        $this->assertSame('Lama diubah', $this->indicators->indicators[1]->name);
        $this->assertRejected('academy_id', fn () => $this->manage->save($this->superAdmin, $this->indicator('Baru', $active)));
        $this->assertRejected('academy_id', fn () => $this->manage->save($this->superAdmin, $this->indicator('Baru', $this->academies->seed(2, 'KDD'))));
        $this->assertRejected('academy_id', fn () => $this->manage->save($this->superAdmin, $this->indicator('Baru', 999)));
    }

    public function test_unknown_indicators_and_employees_are_rejected(): void
    {
        $this->assertRejected('name', fn () => $this->manage->remove($this->superAdmin, 99));

        $this->expectException(AccessDenied::class);
        $this->manage->save($this->employee, $this->indicator('Indikator uji'));
    }
}
