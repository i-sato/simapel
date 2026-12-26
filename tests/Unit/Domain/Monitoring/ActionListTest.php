<?php

namespace Tests\Unit\Domain\Monitoring;

use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\PlanStatus;
use App\Domain\Monitoring\Action;
use App\Domain\Monitoring\ActionGroup;
use App\Domain\Monitoring\ActionKind;
use App\Domain\Monitoring\ActionList;
use App\Domain\Monitoring\MonitoredExecution;
use App\Domain\Monitoring\MonitoredTraining;
use App\Domain\Monitoring\Urgency;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ActionListTest extends TestCase
{
    private const LINK = 'https://contoh.test/berkas';

    private const COMMON = [['ST Panitia', EvidenceKind::Assignment], ['Bukti katering', EvidenceKind::Catering]];

    private const OWN = [['BA Peserta', EvidenceKind::Minutes], ['SK Peserta', EvidenceKind::Decree], ['ST Peserta', EvidenceKind::Assignment]];

    private function range(string $start, string $end): DateRange
    {
        return new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end));
    }

    /**
     * @param  list<array{0: string, 1: EvidenceKind, 2?: string|null, 3?: EvidenceRequirement, 4?: string|null}>  $rows
     * @return list<Evidence>
     */
    private function evidences(array $rows, ?int $trainingId): array
    {
        return array_map(fn (array $row, int $index): Evidence => new Evidence(
            ($trainingId ?? 0) * 100 + $index, 1, $trainingId, $row[1], $row[0], $row[3] ?? EvidenceRequirement::Required, $index, $row[2] ?? null,
            waiverReason: $row[4] ?? null, standardId: 1,
        ), $rows, array_keys($rows));
    }

    /**
     * @param  list<Evidence>|null  $evidences
     * @param  list<DateRange>  $waves
     */
    private function training(int $id = 7, ?DateRange $dates = null, ?array $evidences = null, bool $cancelled = false, bool $result = false, array $waves = [], ?string $syllabus = self::LINK): MonitoredTraining
    {
        return new MonitoredTraining($id, $dates ?? $this->range('2026-05-04', '2026-05-07'), $cancelled, $waves, $syllabus, $evidences ?? $this->evidences(self::OWN, $id), $result);
    }

    /**
     * @param  list<MonitoredTraining>  $trainings
     * @param  list<Evidence>  $evidences
     * @param  array<int, LetterStatus>  $letters
     */
    private function execution(array $trainings, array $evidences = [], array $letters = [], PlanStatus $plan = PlanStatus::Approved, int $id = 1): MonitoredExecution
    {
        return new MonitoredExecution($id, $plan, $this->range('2026-05-04', '2026-05-08'), $letters, $evidences, $trainings);
    }

    /**
     * @return list<ActionKind>
     */
    private function kinds(MonitoredExecution $execution, string $today): array
    {
        return array_map(fn (Action $action): ActionKind => $action->kind, ActionList::of([$execution], new DateTimeImmutable($today.' 10:00'))->actions);
    }

    #[DataProvider('reminders')]
    public function test_participant_letters_are_reminded_from_three_working_days_before(string $today, ?Urgency $expected): void
    {
        $actions = ActionList::of([$this->execution([$this->training()])], new DateTimeImmutable($today.' 23:59'))->actions;

        $this->assertSame($expected, $actions[0]->urgency ?? null);
        $this->assertSame($expected === null ? [] : ['BA Peserta', 'SK Peserta', 'ST Peserta'], $actions[0]->missing ?? []);
    }

    /**
     * @return array<string, array{string, Urgency|null}>
     */
    public static function reminders(): array
    {
        return [
            'empat hari kerja sebelumnya' => ['2026-04-28', null],
            'tiga hari kerja sebelumnya' => ['2026-04-29', Urgency::Upcoming],
            'dua hari kerja sebelumnya' => ['2026-04-30', Urgency::Upcoming],
            'Jumat sebelum Senin' => ['2026-05-01', Urgency::Priority],
            'akhir pekan' => ['2026-05-03', Urgency::Priority],
            'hari pertama' => ['2026-05-04', Urgency::Started],
            'setelah dimulai' => ['2026-05-06', Urgency::Started],
        ];
    }

    public function test_one_row_names_only_the_letters_still_missing(): void
    {
        $evidences = $this->evidences([
            ['BA Peserta', EvidenceKind::Minutes, self::LINK], ['SK Peserta', EvidenceKind::Decree],
            ['ST Peserta', EvidenceKind::Assignment, null, EvidenceRequirement::Required, 'Tidak diperlukan'],
        ], 7);
        $actions = ActionList::of([$this->execution([$this->training(evidences: $evidences)])], new DateTimeImmutable('2026-05-04'))->actions;

        $this->assertCount(1, $actions);
        $this->assertSame(['SK Peserta'], $actions[0]->missing);
        $this->assertSame(701, $actions[0]->subjectId);
    }

    public function test_open_registration_is_mentioned_because_the_minutes_cannot_exist_yet(): void
    {
        $waves = [$this->range('2026-04-13', '2026-04-20'), $this->range('2026-04-21', '2026-05-03')];
        $execution = $this->execution([$this->training(waves: $waves)]);

        $this->assertSame('2026-05-03', ActionList::of([$execution], new DateTimeImmutable('2026-04-29'))->actions[0]->registrationClosesOn?->format('Y-m-d'));
        $this->assertNull(ActionList::of([$execution], new DateTimeImmutable('2026-05-04'))->actions[0]->registrationClosesOn);
    }

    public function test_execution_level_evidence_appears_once_and_follows_its_own_start(): void
    {
        $later = $this->range('2026-05-06', '2026-05-07');
        $execution = $this->execution([$this->training(7, evidences: []), $this->training(8, $later, [])], $this->evidences(self::COMMON, null));

        $before = ActionList::of([$execution], new DateTimeImmutable('2026-05-01'))->actions;
        $this->assertSame([['ST Panitia']], array_column($before, 'missing'));
        $this->assertSame(Urgency::Priority, $before[0]->urgency);

        $started = ActionList::of([$execution], new DateTimeImmutable('2026-05-04'))->actions;
        $this->assertSame([['ST Panitia'], ['Bukti katering']], array_column($started, 'missing'));
        $this->assertSame([Urgency::Started, null], [$started[0]->urgency, $started[1]->urgency]);
        $this->assertNull($started[0]->trainingId);
    }

    public function test_result_comes_before_the_report(): void
    {
        $report = $this->evidences([['Laporan', EvidenceKind::Report, null, EvidenceRequirement::RequiredAfterFinish]], 7);

        $this->assertSame([], $this->kinds($this->execution([$this->training(evidences: $report)]), '2026-05-07'));
        $this->assertSame([ActionKind::RecordResult], $this->kinds($this->execution([$this->training(evidences: $report)]), '2026-05-08'));
        $this->assertSame([ActionKind::FillReport], $this->kinds($this->execution([$this->training(evidences: $report, result: true)]), '2026-05-08'));
    }

    public function test_optional_evidence_and_cancelled_trainings_need_no_action(): void
    {
        $optional = $this->evidences([['Bukti dokumentasi', EvidenceKind::Other, null, EvidenceRequirement::Optional]], 7);

        $this->assertSame([], $this->kinds($this->execution([$this->training(evidences: $optional)]), '2026-05-05'));
        $this->assertSame([], $this->kinds($this->execution(
            [$this->training(cancelled: true, syllabus: null)], $this->evidences(self::COMMON, null), [3 => LetterStatus::Draft],
        ), '2026-05-20'));
    }

    public function test_training_without_dates_is_not_reminded(): void
    {
        $training = new MonitoredTraining(7, null, false, [], null, $this->evidences(self::OWN, 7), false);

        $this->assertSame([], $this->kinds($this->execution([$training], $this->evidences(self::COMMON, null)), '2026-05-04'));
    }

    public function test_plan_and_facilitation_letter_follow_the_plan_status(): void
    {
        $letters = [2 => LetterStatus::NotRequired, 3 => LetterStatus::Sent, 4 => LetterStatus::Completed];
        $of = fn (PlanStatus $plan): array => $this->kinds($this->execution([$this->training()], letters: $letters, plan: $plan), '2026-03-02');

        $this->assertSame([], $of(PlanStatus::Draft));
        $this->assertSame([ActionKind::ReviewPlan], $of(PlanStatus::Submitted));
        $this->assertSame([ActionKind::RevisePlan], $of(PlanStatus::Returned));
        $this->assertSame([ActionKind::SendFacilitationLetter], $of(PlanStatus::Approved));
        $this->assertSame(4, ActionList::of([$this->execution([$this->training()], letters: $letters)], new DateTimeImmutable('2026-03-02'))->actions[0]->subjectId);
        $this->assertSame([], $this->kinds($this->execution([$this->training()], letters: [2 => LetterStatus::NotRequired]), '2026-03-02'));
    }

    public function test_dashboard_order_puts_priority_first_and_results_last(): void
    {
        $catering = $this->evidences([['Bukti katering', EvidenceKind::Catering]], null);
        $list = ActionList::of([
            $this->execution([$this->training(1, $this->range('2026-04-20', '2026-04-21'), [])], $catering, [9 => LetterStatus::Draft], id: 1),
            $this->execution([$this->training(2, $this->range('2026-04-06', '2026-05-20'))], id: 2),
            $this->execution([$this->training(3, $this->range('2026-04-27', '2026-05-20'))], id: 3),
            $this->execution([$this->training(4, $this->range('2026-05-04', '2026-05-07'))], id: 4),
            $this->execution([$this->training(5, $this->range('2026-06-01', '2026-06-04'))], plan: PlanStatus::Submitted, id: 5),
            $this->execution([$this->training(6, $this->range('2026-04-30', '2026-05-02'), syllabus: null)], id: 6),
        ], new DateTimeImmutable('2026-04-29'));

        $this->assertSame(
            [[6, ActionKind::CompleteParticipantLetters], [6, ActionKind::FillSyllabus], [5, ActionKind::ReviewPlan], [4, ActionKind::CompleteParticipantLetters],
                [3, ActionKind::CompleteParticipantLetters], [2, ActionKind::CompleteParticipantLetters], [1, ActionKind::SendFacilitationLetter],
                [1, ActionKind::CompleteEvidence], [1, ActionKind::RecordResult]],
            array_map(fn (Action $action): array => [$action->executionId, $action->kind], $list->actions),
        );
        $this->assertSame(9, $list->count());
        $this->assertCount(3, $list->top(3));
        $this->assertCount(4, $list->in(ActionGroup::ParticipantLetters));
        $this->assertCount(2, $list->in(ActionGroup::OtherEvidence));
    }
}
