<?php

namespace Tests\Unit\Application\Accountability;

use App\Application\Accountability\CopyStandardEvidence;
use App\Application\Accountability\EvidenceInput;
use App\Application\Accountability\ManageEvidence;
use App\Application\Accountability\ManageStandardEvidence;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\EvidenceScope;
use App\Domain\Accountability\InvalidEvidence;
use App\Domain\Accountability\StandardEvidence;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Identity\Role;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryEvidenceRepository;
use Tests\Support\Fakes\InMemoryExecutionRepository;
use Tests\Support\Fakes\InMemoryStandardEvidenceRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class AccountabilityUseCasesTest extends TestCase
{
    private InMemoryEvidenceRepository $evidences;

    private InMemoryStandardEvidenceRepository $standards;

    private InMemoryExecutionRepository $executions;

    private InMemoryAuditTrail $audit;

    private CopyStandardEvidence $copy;

    private ManageEvidence $manage;

    private ManageStandardEvidence $manageStandards;

    private int $superAdmin;

    private int $employee;

    protected function setUp(): void
    {
        $users = new InMemoryUserAccountRepository;
        $this->superAdmin = $users->seed('999900000000000941', Role::SuperAdmin);
        $this->employee = $users->seed('999900000000000944', Role::Pegawai);
        $guard = new SuperAdminGuard($users);
        $this->evidences = new InMemoryEvidenceRepository;
        $this->standards = new InMemoryStandardEvidenceRepository;
        $this->standards->seedBasics();
        $this->executions = new InMemoryExecutionRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->copy = new CopyStandardEvidence($this->standards, $this->evidences);
        $this->manage = new ManageEvidence($guard, $this->executions, $this->evidences, $this->audit, new ImmediateTransaction);
        $this->manageStandards = new ManageStandardEvidence($guard, $this->standards, $this->audit, new ImmediateTransaction);
    }

    private function execution(DeliveryMode $mode, int ...$trainingIds): Execution
    {
        return new Execution(1, 1, 'Kab. Jepara', $mode, array_map(fn (int $id): Training => new Training($id, 1, 1, "Tema {$id}", TrainingLevel::Basic), array_values($trainingIds)));
    }

    public function test_new_execution_and_new_trainings_get_the_standard_list(): void
    {
        $first = $this->execution(DeliveryMode::Onsite, 101);
        $this->copy->handle($first, null, $this->superAdmin);
        $this->assertSame(['ST Panitia', 'Bukti katering', '101 BA Peserta'], $this->evidences->names(1));

        $this->copy->handle($this->execution(DeliveryMode::Onsite, 101, 102), $first, $this->superAdmin);
        $this->assertSame(['ST Panitia', 'Bukti katering', '101 BA Peserta', '102 BA Peserta'], $this->evidences->names(1));
    }

    public function test_changing_the_mode_drops_only_unused_blank_evidence(): void
    {
        $onsite = $this->execution(DeliveryMode::Onsite, 101);
        $online = $this->execution(DeliveryMode::Online, 101);
        $this->copy->handle($onsite, null, $this->superAdmin);

        $this->copy->handle($online, $onsite, $this->superAdmin);
        $this->assertSame(['ST Panitia', '101 BA Peserta'], $this->evidences->names(1));

        $this->copy->handle($onsite, $online, $this->superAdmin);
        $this->assertSame(['ST Panitia', '101 BA Peserta', 'Bukti katering'], $this->evidences->names(1));

        $this->manage->describe($this->superAdmin, (int) $this->evidences->named('Bukti katering')->id, new EvidenceInput('Bukti katering', url: 'https://contoh.test/katering'));
        $this->copy->handle($online, $onsite, $this->superAdmin);
        $this->assertContains('Bukti katering', $this->evidences->names(1));
    }

    public function test_evidence_is_added_filled_waived_restored_and_removed(): void
    {
        $this->executions->insert($this->execution(DeliveryMode::Onsite, 101), $this->superAdmin);
        $id = $this->manage->add($this->superAdmin, 1, 101, new EvidenceInput('Foto kegiatan', required: true));
        $this->manage->add($this->superAdmin, 1, null, new EvidenceInput('Bukti katering hari ke-2', EvidenceKind::Catering));
        $this->assertSame(['101 Foto kegiatan', 'Bukti katering hari ke-2'], $this->evidences->names(1));
        $this->assertSame([1, 2], array_column($this->evidences->ofExecution(1), 'position'));

        $filled = new EvidenceInput('Foto kegiatan', required: true, url: 'https://contoh.test/rahasia');
        $this->manage->describe($this->superAdmin, $id, $filled);
        $this->manage->describe($this->superAdmin, $id, $filled);
        $this->manage->waive($this->superAdmin, $id, 'Alasan pribadi');
        $this->manage->restore($this->superAdmin, $id);
        $this->manage->remove($this->superAdmin, $id);

        $this->assertNull($this->evidences->find($id));
        $this->assertSame([
            AuditEventType::EvidenceAdded, AuditEventType::EvidenceAdded, AuditEventType::EvidenceUpdated,
            AuditEventType::EvidenceWaived, AuditEventType::EvidenceRestored, AuditEventType::EvidenceDeleted,
        ], array_map(fn (AuditEvent $event): AuditEventType => $event->type, $this->audit->events));
        $this->assertStringNotContainsString('rahasia', serialize($this->audit->events));
        $this->assertStringNotContainsString('Alasan pribadi', serialize($this->audit->events));
    }

    public function test_evidence_of_an_unknown_target_is_rejected(): void
    {
        $this->executions->insert($this->execution(DeliveryMode::Onsite, 101), $this->superAdmin);

        $this->assertRejected(InvalidExecution::class, fn () => $this->manage->add($this->superAdmin, 1, 999, new EvidenceInput('Foto')));
        $this->assertRejected(InvalidEvidence::class, fn () => $this->manage->add($this->superAdmin, 9, null, new EvidenceInput('Foto')));
        $this->assertRejected(InvalidEvidence::class, fn () => $this->manage->restore($this->superAdmin, 9));
        $this->assertSame([], $this->audit->events);
    }

    public function test_standard_list_is_added_and_changed_with_unique_names(): void
    {
        $photo = fn (?int $id, string $name, EvidenceScope $scope = EvidenceScope::Training, int $position = 4): StandardEvidence => new StandardEvidence($id, $name, EvidenceKind::Other, $scope, EvidenceRequirement::Optional, null, $position);
        $this->manageStandards->save($this->superAdmin, $photo(null, 'Foto'));
        $this->manageStandards->save($this->superAdmin, $photo(4, 'Foto'));
        $this->manageStandards->save($this->superAdmin, $photo(4, 'Foto kegiatan', position: 9));

        $this->assertSame('Foto kegiatan', $this->standards->find(4)?->name);
        $this->assertSame([AuditEventType::StandardEvidenceCreated, AuditEventType::StandardEvidenceUpdated], array_map(fn (AuditEvent $event): AuditEventType => $event->type, $this->audit->events));
        $this->assertRejected(InvalidEvidence::class, fn () => $this->manageStandards->save($this->superAdmin, $photo(null, 'ba peserta')));
        $this->assertRejected(InvalidEvidence::class, fn () => $this->manageStandards->save($this->superAdmin, $photo(4, 'Foto kegiatan', EvidenceScope::Execution)));
        $this->assertRejected(InvalidEvidence::class, fn () => $this->manageStandards->save($this->superAdmin, $photo(99, 'Lain')));
    }

    public function test_only_super_admin_may_change_evidence(): void
    {
        $standard = new StandardEvidence(null, 'Foto', EvidenceKind::Other, EvidenceScope::Training, null, null, 4);

        $this->assertRejected(AccessDenied::class, fn () => $this->manage->add($this->employee, 1, null, new EvidenceInput('Foto')));
        $this->assertRejected(AccessDenied::class, fn () => $this->manage->waive($this->employee, 1, 'Alasan'));
        $this->assertRejected(AccessDenied::class, fn () => $this->manage->remove($this->employee, 1));
        $this->assertRejected(AccessDenied::class, fn () => $this->manageStandards->save($this->employee, $standard));
    }

    /**
     * @param  class-string<\Throwable>  $exception
     */
    private function assertRejected(string $exception, callable $action): void
    {
        try {
            $action();
        } catch (\Throwable $thrown) {
            $this->assertInstanceOf($exception, $thrown);

            return;
        }

        $this->fail("{$exception} tidak dilempar.");
    }
}
