<?php

namespace Tests\Unit\Application\FiscalYear;

use App\Application\FiscalYear\CreateFiscalYear;
use App\Application\FiscalYear\FiscalYearCreator;
use App\Application\FiscalYear\PrepareNextFiscalYear;
use App\Application\FiscalYear\UpdateFiscalYear;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\Academy;
use App\Domain\FiscalYear\InvalidFiscalYear;
use App\Domain\Identity\Role;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\FixedClock;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAcademyRepository;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryFiscalYearRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class FiscalYearUseCasesTest extends TestCase
{
    private InMemoryFiscalYearRepository $fiscalYears;

    private InMemoryAcademyRepository $academies;

    private InMemoryAuditTrail $audit;

    private InMemoryUserAccountRepository $users;

    private int $superAdmin;

    protected function setUp(): void
    {
        $this->fiscalYears = new InMemoryFiscalYearRepository;
        $this->academies = new InMemoryAcademyRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->users = new InMemoryUserAccountRepository;
        $this->superAdmin = $this->users->seed('999900000000000941', Role::SuperAdmin);
    }

    public function test_new_year_is_in_preparation_and_copies_only_active_academies(): void
    {
        $source = $this->fiscalYears->seed(2026);
        $this->academies->seed($source, 'DTA', name: 'Akademi Uji');
        $this->academies->seed($source, 'GTA', active: false);

        $id = $this->create()->handle($this->superAdmin, 2027, 80, $source);

        $created = $this->fiscalYears->fiscalYears[$id];
        $this->assertFalse($created->isActive());
        $this->assertFalse($created->createdAutomatically);
        $this->assertSame(80, $created->onboardingThreshold);
        $this->assertSame(2026, $created->academiesCopiedFrom);
        $this->assertSame(['DTA'], $this->codes($id));
        $this->assertSame('Akademi Uji', $this->academies->ofFiscalYear($id)[0]->name);
        $this->assertSame(AuditEventType::FiscalYearCreated, $this->audit->events[0]->type);
    }

    public function test_year_can_be_created_without_copying(): void
    {
        $id = $this->create()->handle($this->superAdmin, 2026, 90, null);

        $this->assertNull($this->fiscalYears->fiscalYears[$id]->academiesCopiedFrom);
        $this->assertSame([], $this->codes($id));
    }

    #[DataProvider('invalidYears')]
    public function test_rejects_invalid_input(int $year, int $threshold, ?int $copyFrom, string $field, string $message): void
    {
        $this->fiscalYears->seed(2026);

        try {
            $this->create()->handle($this->superAdmin, $year, $threshold, $copyFrom);
            $this->fail('Isian tidak valid seharusnya ditolak.');
        } catch (InvalidFiscalYear $exception) {
            $this->assertSame($field, $exception->field());
            $this->assertStringContainsString($message, $exception->getMessage());
        }

        $this->assertCount(1, $this->fiscalYears->fiscalYears);
    }

    /**
     * @return array<string, array{int, int, ?int, string, string}>
     */
    public static function invalidYears(): array
    {
        return [
            'sudah ada' => [2026, 90, null, 'year', 'TA 2026 sudah ada.'],
            'tahun di luar batas' => [1999, 90, null, 'year', '2020'],
            'batas onboarding nol' => [2027, 0, null, 'onboarding_threshold', '100'],
            'sumber tidak ada' => [2027, 90, 99, 'copy_from', 'tidak ditemukan'],
        ];
    }

    public function test_only_active_super_admin_may_create(): void
    {
        $this->expectException(AccessDenied::class);
        $this->create()->handle($this->users->seed('999900000000000942'), 2026, 90, null);
    }

    public function test_next_year_is_prepared_once_from_15_december(): void
    {
        $current = $this->fiscalYears->seed(2026, threshold: 85);
        $this->academies->seed($current, 'DTA');

        $this->assertNull($this->prepare('2026-12-14')->handle());
        $this->assertSame(0, $this->fiscalYears->reads);

        $this->assertSame(2027, $this->prepare('2026-12-15')->handle());
        $this->assertNull($this->prepare('2026-12-16')->handle());

        $created = $this->fiscalYears->findByYear(2027);
        $this->assertNotNull($created);
        $this->assertTrue($created->createdAutomatically);
        $this->assertFalse($created->isActive());
        $this->assertSame(85, $created->onboardingThreshold);
        $this->assertSame(['DTA'], $this->codes((int) $created->id));
        $this->assertCount(1, $this->audit->events);
        $this->assertNull($this->audit->events[0]->actorId);
    }

    public function test_nothing_is_prepared_without_a_current_year(): void
    {
        $this->assertNull($this->prepare('2026-12-20')->handle());
        $this->assertSame([], $this->fiscalYears->fiscalYears);
    }

    public function test_activation_and_threshold_are_audited_only_when_changed(): void
    {
        $id = $this->fiscalYears->seed(2027, active: false);
        $update = $this->update();

        $update->activate($this->superAdmin, $id);
        $update->activate($this->superAdmin, $id);
        $update->changeOnboardingThreshold($this->superAdmin, $id, 75);

        $this->assertTrue($this->fiscalYears->fiscalYears[$id]->isActive());
        $this->assertSame(75, $this->fiscalYears->fiscalYears[$id]->onboardingThreshold);
        $this->assertSame(
            [AuditEventType::FiscalYearActivated, AuditEventType::FiscalYearUpdated],
            array_column($this->audit->events, 'type'),
        );
    }

    public function test_updating_unknown_year_is_rejected(): void
    {
        $this->expectException(InvalidFiscalYear::class);
        $this->update()->activate($this->superAdmin, 99);
    }

    private function create(): CreateFiscalYear
    {
        return new CreateFiscalYear(new SuperAdminGuard($this->users), $this->fiscalYears, $this->creator(), new ImmediateTransaction);
    }

    private function prepare(string $today): PrepareNextFiscalYear
    {
        return new PrepareNextFiscalYear($this->fiscalYears, $this->creator(), new ImmediateTransaction, new FixedClock(new DateTimeImmutable($today.' 00:10')));
    }

    private function update(): UpdateFiscalYear
    {
        return new UpdateFiscalYear(new SuperAdminGuard($this->users), $this->fiscalYears, $this->audit, new ImmediateTransaction);
    }

    private function creator(): FiscalYearCreator
    {
        return new FiscalYearCreator($this->fiscalYears, $this->academies, $this->audit);
    }

    /**
     * @return list<string>
     */
    private function codes(int $fiscalYearId): array
    {
        return array_map(fn (Academy $academy): string => $academy->code, $this->academies->ofFiscalYear($fiscalYearId));
    }
}
