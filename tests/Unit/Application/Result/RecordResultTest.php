<?php

namespace Tests\Unit\Application\Result;

use App\Application\Result\RecordResult;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\Certification;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingTerms;
use App\Domain\Identity\Role;
use App\Domain\Result\HeadCount;
use App\Domain\Result\InvalidResult;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultStage;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\FixedClock;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryExecutionRepository;
use Tests\Support\Fakes\InMemoryResultRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class RecordResultTest extends TestCase
{
    private const EXECUTION = 1;

    private const FINISHED = 101;

    private const CERTIFIED = 102;

    private const ONGOING = 103;

    private const CANCELLED = 104;

    private InMemoryResultRepository $results;

    private InMemoryAuditTrail $audit;

    private RecordResult $record;

    private int $superAdmin;

    private int $employee;

    protected function setUp(): void
    {
        $users = new InMemoryUserAccountRepository;
        $this->superAdmin = $users->seed('999900000000000941', Role::SuperAdmin);
        $this->employee = $users->seed('999900000000000944', Role::Pegawai);
        $this->results = new InMemoryResultRepository;
        $this->audit = new InMemoryAuditTrail;
        $executions = new InMemoryExecutionRepository;
        $past = new DateRange(new DateTimeImmutable('2026-10-01'), new DateTimeImmutable('2026-11-03'));
        $today = new DateRange(new DateTimeImmutable('2026-11-01'), new DateTimeImmutable('2026-11-04'));
        $executions->insert(new Execution(null, 1, 'Kab. Jepara', DeliveryMode::Onsite, [
            new Training(self::FINISHED, 1, 1, 'Selesai', TrainingLevel::Basic, dates: $past),
            new Training(self::CERTIFIED, 1, 1, 'Bersertifikasi', TrainingLevel::Basic, dates: $past, terms: new TrainingTerms(certification: Certification::Skkni)),
            new Training(self::ONGOING, 1, 1, 'Hari terakhir', TrainingLevel::Basic, dates: $today),
            new Training(self::CANCELLED, 1, 1, 'Batal', TrainingLevel::Basic, dates: $past, isCancelled: true),
        ]), $this->superAdmin);
        $this->record = new RecordResult(new SuperAdminGuard($users), $executions, $this->results, $this->audit, new ImmediateTransaction, new FixedClock);
    }

    private function totals(?int $registered, ?int $others = null, ?int $certified = null, ?int $competent = null): ParticipantResult
    {
        return new ParticipantResult(
            true,
            HeadCount::totalOnly($registered, ResultStage::Registered),
            HeadCount::totalOnly($others, ResultStage::Accepted),
            HeadCount::totalOnly($others, ResultStage::Onboarded),
            HeadCount::totalOnly($others, ResultStage::Passed),
            $certified,
            $competent,
        );
    }

    public function test_result_is_filled_in_steps_and_only_changes_are_audited(): void
    {
        $this->assertFalse($this->record->handle($this->superAdmin, self::EXECUTION, self::FINISHED, $this->totals(51)));
        $this->assertTrue($this->record->handle($this->superAdmin, self::EXECUTION, self::FINISHED, $this->totals(51, 0)));
        $this->assertTrue($this->record->handle($this->superAdmin, self::EXECUTION, self::FINISHED, $this->totals(51, 0)));

        $this->assertSame([AuditEventType::ResultRecorded, AuditEventType::ResultUpdated], array_column($this->audit->events, 'type'));
        $this->assertSame([51, 0], [$this->audit->events[1]->context['registered'], $this->audit->events[1]->context['passed']]);
    }

    public function test_certification_is_required_or_ignored_according_to_the_training(): void
    {
        $this->assertFalse($this->record->handle($this->superAdmin, self::EXECUTION, self::CERTIFIED, $this->totals(50, 50)));
        $this->assertTrue($this->record->handle($this->superAdmin, self::EXECUTION, self::CERTIFIED, $this->totals(50, 50, 40, 36)));
        $this->assertTrue($this->record->handle($this->superAdmin, self::EXECUTION, self::FINISHED, $this->totals(50, 50, 40, 36)));

        $this->assertSame(40, $this->results->results[self::CERTIFIED]->certified);
        $this->assertNull($this->results->results[self::FINISHED]->certified);
    }

    public function test_only_finished_trainings_accept_results(): void
    {
        foreach ([self::ONGOING, self::CANCELLED] as $training) {
            try {
                $this->record->handle($this->superAdmin, self::EXECUTION, $training, $this->totals(10));
                $this->fail('Pelatihan yang belum selesai seharusnya ditolak.');
            } catch (InvalidResult $invalid) {
                $this->assertSame('Hasil peserta diisi setelah pelatihan selesai.', $invalid->getMessage());
            }
        }

        $this->assertSame([], $this->results->results);
    }

    public function test_first_result_cannot_be_empty_but_a_wrong_one_can_be_cleared(): void
    {
        $this->record->handle($this->superAdmin, self::EXECUTION, self::CERTIFIED, $this->totals(10));
        $this->record->handle($this->superAdmin, self::EXECUTION, self::CERTIFIED, ParticipantResult::empty());
        $this->assertTrue($this->results->results[self::CERTIFIED]->isEmpty());

        $this->expectExceptionMessage('Isi sedikitnya satu jumlah peserta.');
        $this->record->handle($this->superAdmin, self::EXECUTION, self::FINISHED, ParticipantResult::empty());
    }

    public function test_employees_and_unknown_executions_are_rejected(): void
    {
        try {
            $this->record->handle($this->employee, self::EXECUTION, self::FINISHED, $this->totals(10));
            $this->fail('Pegawai seharusnya ditolak.');
        } catch (AccessDenied) {
            $this->assertSame([], $this->results->results);
        }

        $this->expectException(InvalidExecution::class);
        $this->record->handle($this->superAdmin, 99, self::FINISHED, $this->totals(10));
    }
}
