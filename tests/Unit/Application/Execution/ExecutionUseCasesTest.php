<?php

namespace Tests\Unit\Application\Execution;

use App\Application\Accountability\CopyStandardEvidence;
use App\Application\Execution\AssignmentGuard;
use App\Application\Execution\DeleteDraft;
use App\Application\Execution\ExecutionAudit;
use App\Application\Execution\ExecutionInput;
use App\Application\Execution\OpenParticipantList;
use App\Application\Execution\ReviewPlan;
use App\Application\Execution\SaveExecution;
use App\Application\Execution\TrainingFactory;
use App\Application\Execution\TrainingInput;
use App\Application\Execution\UpdateFacilitationLetter;
use App\Application\Execution\UpdateTrainingLink;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEventType;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\Logistics;
use App\Domain\Execution\PlanStatus;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingLink;
use App\Domain\Identity\Role;
use App\Domain\Partner\Partner;
use App\Domain\Shared\WorkRegion;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Tests\Support\Fakes\FixedClock;
use Tests\Support\Fakes\ImmediateTransaction;
use Tests\Support\Fakes\InMemoryAcademyRepository;
use Tests\Support\Fakes\InMemoryAuditTrail;
use Tests\Support\Fakes\InMemoryEvidenceRepository;
use Tests\Support\Fakes\InMemoryExecutionRepository;
use Tests\Support\Fakes\InMemoryFiscalYearRepository;
use Tests\Support\Fakes\InMemoryPartnerRepository;
use Tests\Support\Fakes\InMemoryStandardEvidenceRepository;
use Tests\Support\Fakes\InMemoryThemeRepository;
use Tests\Support\Fakes\InMemoryUserAccountRepository;

final class ExecutionUseCasesTest extends TestCase
{
    private InMemoryExecutionRepository $executions;

    private InMemoryFiscalYearRepository $fiscalYears;

    private InMemoryAcademyRepository $academies;

    private InMemoryAuditTrail $audit;

    private InMemoryUserAccountRepository $users;

    private SaveExecution $save;

    private ReviewPlan $review;

    private UpdateFacilitationLetter $letters;

    private UpdateTrainingLink $links;

    private OpenParticipantList $participantList;

    private DeleteDraft $deleteDraft;

    private InMemoryEvidenceRepository $evidences;

    private InMemoryPartnerRepository $partners;

    private InMemoryThemeRepository $themes;

    private int $superAdmin;

    private int $gta;

    protected function setUp(): void
    {
        $this->executions = new InMemoryExecutionRepository;
        $this->fiscalYears = new InMemoryFiscalYearRepository;
        $this->academies = new InMemoryAcademyRepository;
        $this->audit = new InMemoryAuditTrail;
        $this->users = new InMemoryUserAccountRepository;
        $this->superAdmin = $this->users->seed('999900000000000941', Role::SuperAdmin);
        $this->gta = $this->academies->seed($this->fiscalYears->seed(2026), 'GTA');

        $standards = new InMemoryStandardEvidenceRepository;
        $standards->seedBasics();
        $this->evidences = new InMemoryEvidenceRepository;
        $guard = new SuperAdminGuard($this->users);
        $audit = new ExecutionAudit($this->audit);
        $this->partners = new InMemoryPartnerRepository;
        $this->themes = new InMemoryThemeRepository;
        $assignments = new AssignmentGuard($this->users, $this->partners);
        $this->save = new SaveExecution(
            $guard, $this->executions, $this->fiscalYears, new TrainingFactory($this->academies, $this->themes, $assignments), $assignments,
            new CopyStandardEvidence($standards, $this->evidences), $audit,
            new ImmediateTransaction, new FixedClock(new DateTimeImmutable('2026-04-01')),
        );
        $this->letters = new UpdateFacilitationLetter($guard, $this->executions, $assignments, $audit, new ImmediateTransaction);
        $this->review = new ReviewPlan($guard, $this->executions, $audit, new ImmediateTransaction);
        $this->links = new UpdateTrainingLink($guard, $this->executions, $audit, new ImmediateTransaction);
        $this->participantList = new OpenParticipantList($this->users, $this->executions, $audit);
        $this->deleteDraft = new DeleteDraft($guard, $this->executions, $audit, new ImmediateTransaction);
    }

    public function test_draft_needs_only_location_and_one_training_and_uses_the_running_year(): void
    {
        $id = $this->save->create($this->superAdmin, new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, [new TrainingInput($this->gta, $this->themes->seed('VD'), TrainingLevel::Basic)]), submit: false);

        $this->assertSame(PlanStatus::Draft, $this->stored($id)->planStatus);
        $this->assertSame(2026, $this->fiscalYears->fiscalYears[$this->stored($id)->fiscalYearId]->year);
        $this->assertEvents([AuditEventType::ExecutionCreated]);
    }

    public function test_theme_is_taken_from_the_list_and_an_inactive_one_only_stays_where_it_was_used(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: false);
        $theme = $this->themes->seed('VD');
        $this->themes->themes[$theme] = $this->themes->themes[$theme]->withActive(false);
        $unknown = new TrainingInput($this->gta, 99, TrainingLevel::Basic);

        $this->assertRejected('trainings.0.theme_id', fn () => $this->save->create($this->superAdmin, $this->input([$unknown]), submit: false, separate: true));
        $this->assertRejected('trainings.0.theme_id', fn () => $this->save->create($this->superAdmin, $this->input(), submit: false, separate: true));

        $this->save->update($this->superAdmin, $id, $this->input([$this->training(id: (int) $this->stored($id)->trainings[0]->id)]), submit: false);
        $this->assertSame('VD', $this->stored($id)->trainings[0]->theme);
    }

    public function test_saving_copies_standard_evidence_for_every_training(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: false);
        $this->save->join($this->superAdmin, $id, [$this->training()]);

        $this->assertSame(['ST Panitia', 'Bukti katering', '101 BA Peserta', '102 BA Peserta'], $this->evidences->names($id));
    }

    public function test_only_a_draft_can_be_deleted(): void
    {
        $draft = $this->save->create($this->superAdmin, $this->input(), submit: false);
        $submitted = $this->save->create($this->superAdmin, $this->input(), submit: true, separate: true);
        $this->audit->events = [];

        $this->assertRejected('plan', fn () => $this->deleteDraft->handle($this->superAdmin, $submitted));
        $this->deleteDraft->handle($this->superAdmin, $draft);
        $this->assertRejected('plan', fn () => $this->deleteDraft->handle($this->superAdmin, $draft));

        $this->assertSame([$submitted], array_keys($this->executions->executions));
        $this->assertEvents([AuditEventType::ExecutionDeleted]);
    }

    public function test_training_links_can_be_filled_while_the_plan_is_submitted(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: true);
        $training = (int) $this->stored($id)->trainings[0]->id;
        $this->audit->events = [];

        $this->links->handle($this->superAdmin, $id, $training, TrainingLink::Syllabus, 'https://contoh.test/silabus');
        $this->links->handle($this->superAdmin, $id, $training, TrainingLink::Syllabus, 'https://contoh.test/silabus');
        $this->links->handle($this->superAdmin, $id, $training, TrainingLink::ParticipantList, 'https://contoh.test/peserta');
        $this->assertRejected('url', fn () => $this->links->handle($this->superAdmin, $id, $training, TrainingLink::Syllabus, 'http://contoh.test'));

        $this->assertSame('https://contoh.test/silabus', $this->stored($id)->trainings[0]->syllabusUrl);
        $this->assertSame('https://contoh.test/peserta', $this->stored($id)->trainings[0]->enrolment->participantListUrl);
        $this->assertEvents([AuditEventType::TrainingLinkUpdated, AuditEventType::TrainingLinkUpdated]);
    }

    public function test_participant_list_opens_only_for_its_admin_and_is_recorded(): void
    {
        $admin = $this->users->seed('999900000000000942', Role::Pegawai);
        $other = $this->users->seed('999900000000000943', Role::Pegawai);
        $input = new TrainingInput($this->gta, $this->themes->seed('VD'), TrainingLevel::Basic, participantListUrl: 'https://contoh.test/peserta', adminIds: [$admin]);
        $id = $this->save->create($this->superAdmin, new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, [$input, $this->training()]), submit: false);
        [$owned, $foreign] = array_map(fn (Training $training): int => (int) $training->id, $this->stored($id)->trainings);
        $this->audit->events = [];

        $this->assertSame('https://contoh.test/peserta', $this->participantList->handle($admin, $id, $owned));
        $this->assertSame('https://contoh.test/peserta', $this->participantList->handle($this->superAdmin, $id, $owned));
        $this->assertNull($this->participantList->handle($this->superAdmin, $id, $foreign));
        $this->assertEvents([AuditEventType::ParticipantListOpened, AuditEventType::ParticipantListOpened]);

        foreach ([[$other, $owned], [$admin, $foreign]] as [$actor, $training]) {
            try {
                $this->participantList->handle($actor, $id, $training);
                $this->fail('Seharusnya ditolak.');
            } catch (AccessDenied) {
                $this->assertCount(2, $this->audit->events);
            }
        }
    }

    public function test_submitting_incomplete_plan_names_the_missing_field_and_saves_nothing(): void
    {
        $dated = [$this->training()];
        $undated = [4 => new TrainingInput($this->gta, $this->themes->seed('VD'), TrainingLevel::Basic)];
        $start = new DateTimeImmutable('2026-05-04');

        $this->assertRejected('region', fn () => $this->save->create($this->superAdmin, new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, $dated, periodStart: $start, periodEnd: $start), submit: true));
        $this->assertRejected('period_start', fn () => $this->save->create($this->superAdmin, new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, $dated, region: WorkRegion::JawaTengah), submit: true));
        $this->assertRejected('trainings.4.starts_on', fn () => $this->save->create($this->superAdmin, $this->input($undated), submit: true));

        $this->assertSame([], $this->executions->executions);
        $this->assertSame([], $this->audit->events);
    }

    public function test_plan_goes_from_submission_to_return_to_approval(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: true);
        $this->assertSame(PlanStatus::Submitted, $this->stored($id)->planStatus);

        $this->assertRejected('plan', fn () => $this->save->update($this->superAdmin, $id, $this->input(), submit: false));
        $this->assertRejected('plan', fn () => $this->save->submit($this->superAdmin, $id));
        $this->assertRejected('return_note', fn () => $this->review->returnForRevision($this->superAdmin, $id, '  '));

        $this->review->returnForRevision($this->superAdmin, $id, 'Perbaiki target peserta.');
        $this->assertSame('Perbaiki target peserta.', $this->stored($id)->returnNote);
        $this->assertRejected('plan', fn () => $this->review->approve($this->superAdmin, $id));

        $this->save->submit($this->superAdmin, $id);
        $this->assertNull($this->stored($id)->returnNote);
        $this->review->approve($this->superAdmin, $id);
        $this->assertSame(PlanStatus::Approved, $this->stored($id)->planStatus);

        $this->assertEvents([
            AuditEventType::ExecutionCreated, AuditEventType::ExecutionPlanSubmitted, AuditEventType::ExecutionPlanReturned,
            AuditEventType::ExecutionPlanSubmitted, AuditEventType::ExecutionPlanApproved,
        ]);

        foreach ($this->audit->events as $event) {
            $this->assertStringNotContainsString('Perbaiki', $event->description.json_encode($event->context));
        }
    }

    public function test_same_location_overlap_asks_for_a_choice(): void
    {
        $this->save->create($this->superAdmin, $this->input(), submit: false);

        $this->assertRejected('placement', fn () => $this->save->create($this->superAdmin, $this->input(location: 'kab jepara', start: '2026-05-08', end: '2026-05-10'), submit: false));

        $this->save->create($this->superAdmin, $this->input(start: '2026-05-09', end: '2026-05-10'), submit: false);
        $this->save->create($this->superAdmin, $this->input(location: 'BKD DIY'), submit: false);
        $this->save->create($this->superAdmin, $this->input(), submit: false, separate: true);
        $this->assertCount(4, $this->executions->executions);
    }

    public function test_joining_adds_trainings_without_changing_time_and_location(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: false);
        $before = $this->stored($id);

        $this->save->join($this->superAdmin, $id, [$this->training('AICC', '2026-05-05', '2026-05-06')]);

        $after = $this->stored($id);
        $this->assertSame(['VD', 'AICC'], array_column($after->trainings, 'theme'));
        $this->assertEquals($before->period, $after->period);
        $this->assertSame($before->location, $after->location);
        $this->assertRejected('trainings', fn () => $this->save->join($this->superAdmin, $id, []));
    }

    public function test_joining_an_approved_plan_requires_dates_and_a_submitted_plan_refuses(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: true);
        $this->assertRejected('plan', fn () => $this->save->join($this->superAdmin, $id, [$this->training()]));

        $this->review->approve($this->superAdmin, $id);
        $this->assertRejected('trainings.0.starts_on', fn () => $this->save->join($this->superAdmin, $id, [new TrainingInput($this->gta, $this->themes->seed('AICC'), TrainingLevel::Basic)]));
        $this->save->join($this->superAdmin, $id, [$this->training('AICC')]);
        $this->assertCount(2, $this->stored($id)->trainings);
        $this->assertSame(PlanStatus::Approved, $this->stored($id)->planStatus);
    }

    public function test_fiscal_year_follows_the_start_date_and_preparation_allows_only_drafts(): void
    {
        $this->assertRejected('period_start', fn () => $this->save->create($this->superAdmin, $this->input(start: '2027-01-11', end: '2027-01-15'), submit: false));

        $next = $this->fiscalYears->seed(2027, active: false);
        $academy = $this->academies->seed($next, 'GTA');
        $trainings = [$this->training('VD', '2027-01-11', '2027-01-15', $academy)];
        $input = $this->input($trainings, start: '2027-01-11', end: '2027-01-15');

        $this->assertRejected('period_start', fn () => $this->save->create($this->superAdmin, $input, submit: true));
        $id = $this->save->create($this->superAdmin, $input, submit: false);
        $this->assertSame($next, $this->stored($id)->fiscalYearId);
        $this->assertRejected('period_start', fn () => $this->save->submit($this->superAdmin, $id));
    }

    public function test_approved_plan_cannot_move_to_a_year_in_preparation(): void
    {
        $next = $this->fiscalYears->seed(2027, active: false);
        $academy = $this->academies->seed($next, 'GTA');
        $id = $this->approved();

        $this->assertRejected('period_start', fn () => $this->save->update($this->superAdmin, $id, $this->input([$this->training(academy: $academy)], start: '2027-01-11', end: '2027-01-15'), submit: false));
    }

    public function test_academy_must_belong_to_the_year_and_be_active_unless_already_used(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: false);
        $foreign = $this->academies->seed($this->fiscalYears->seed(2025), 'VSGA');
        $this->academies->update($this->academies->academies[$this->gta]->withActive(false), $this->superAdmin);

        $this->assertRejected('trainings.0.academy_id', fn () => $this->save->create($this->superAdmin, $this->input([$this->training(academy: $foreign)], location: 'BKD DIY'), submit: false));
        $this->assertRejected('trainings.0.academy_id', fn () => $this->save->create($this->superAdmin, $this->input(location: 'BKD DIY'), submit: false));

        $this->save->update($this->superAdmin, $id, $this->input([$this->training('VD Lanjutan', id: 101)]), submit: false);
        $this->assertSame('VD Lanjutan', $this->stored($id)->trainings[0]->theme);
    }

    public function test_update_is_audited_only_when_something_changed(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: false);

        $this->save->update($this->superAdmin, $id, $this->input([7 => $this->training(id: 101)]), submit: false);
        $this->assertEvents([AuditEventType::ExecutionCreated]);

        $this->save->update($this->superAdmin, $id, $this->input([$this->training(id: 101)], location: 'BKD DIY'), submit: true);
        $this->assertEvents([AuditEventType::ExecutionCreated, AuditEventType::ExecutionUpdated, AuditEventType::ExecutionPlanSubmitted]);
    }

    public function test_trainings_are_removable_in_a_draft_but_not_after_approval(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input([$this->training(), $this->training('AICC')]), submit: false);
        $this->save->update($this->superAdmin, $id, $this->input([$this->training(id: 101)]), submit: true);
        $this->assertCount(1, $this->stored($id)->trainings);

        $this->review->approve($this->superAdmin, $id);
        $this->assertRejected('trainings', fn () => $this->save->update($this->superAdmin, $id, $this->input([$this->training('Baru')]), submit: false));
    }

    public function test_rejects_foreign_or_repeated_training_ids(): void
    {
        $id = $this->save->create($this->superAdmin, $this->input(), submit: false);

        $this->assertRejected('trainings', fn () => $this->save->update($this->superAdmin, $id, $this->input([$this->training(id: 999)]), submit: false));
        $this->assertRejected('trainings', fn () => $this->save->update($this->superAdmin, $id, $this->input([$this->training(id: 101), $this->training(id: 101)]), submit: false));
    }

    public function test_cancelling_and_restoring_a_training(): void
    {
        $draft = $this->save->create($this->superAdmin, $this->input(), submit: false);
        $this->assertRejected('plan', fn () => $this->review->setTrainingCancelled($this->superAdmin, $draft, 101, true));

        $id = $this->approved('BKD DIY');
        $training = (int) $this->stored($id)->trainings[0]->id;
        $this->review->setTrainingCancelled($this->superAdmin, $id, $training, true);
        $this->review->setTrainingCancelled($this->superAdmin, $id, $training, true);
        $this->assertTrue($this->stored($id)->trainings[0]->isCancelled);

        // Pelatihan yang dibatalkan tetap batal walau pelaksanaannya disunting.
        $this->save->update($this->superAdmin, $id, $this->input([$this->training('VD Ubah', id: $training)], location: 'BKD DIY'), submit: false);
        $this->assertTrue($this->stored($id)->trainings[0]->isCancelled);

        // Seluruh pelatihannya batal, sehingga tidak lagi dianggap beririsan.
        $this->save->create($this->superAdmin, $this->input(location: 'BKD DIY'), submit: false);

        $this->review->setTrainingCancelled($this->superAdmin, $id, $training, false);
        $this->assertFalse($this->stored($id)->trainings[0]->isCancelled);
        $this->assertCount(1, array_filter($this->audit->events, fn ($event): bool => $event->type === AuditEventType::TrainingCancelled));
        $this->assertCount(1, array_filter($this->audit->events, fn ($event): bool => $event->type === AuditEventType::TrainingRestored));
    }

    public function test_half_filled_or_reversed_dates_point_to_the_field(): void
    {
        $day = new DateTimeImmutable('2026-05-04');
        $cases = [
            'period_end' => new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, [$this->training()], periodStart: $day),
            'period_start' => new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, [$this->training()], periodEnd: $day),
            'trainings.0.ends_on' => $this->input([$this->training(start: '2026-05-07', end: '2026-05-04')]),
            'location' => $this->input(location: ' '),
            'location_batch' => new ExecutionInput('Kab. Jepara', DeliveryMode::Onsite, [$this->training()], locationBatch: 0),
            'trainings' => $this->input([]),
        ];

        foreach ($cases as $field => $input) {
            $this->assertRejected($field, fn () => $this->save->create($this->superAdmin, $input, submit: false));
        }
    }

    public function test_five_themes_with_waves_admins_and_instructors_are_kept(): void
    {
        // Contoh lima tema DTA di Politeknik Negeri Cilacap, dengan orang fiktif.
        $admin = $this->users->seed('999900000000000951');
        $partner = $this->partners->insert(new Partner(null, 'Politeknik Negeri Cilacap', WorkRegion::JawaTengah), $this->superAdmin);
        $trainings = array_map(fn (int $quota): TrainingInput => new TrainingInput(
            $this->gta, $this->themes->seed("Tema {$quota}"), TrainingLevel::Basic, startsOn: new DateTimeImmutable('2026-05-04'), endsOn: new DateTimeImmutable('2026-05-07'),
            registrationQuota: $quota, participantListUrl: 'https://contoh.test/peserta', adminIds: [$admin],
            instructors: [['name' => 'Pengajar Uji', 'institution' => 'Kampus Uji']],
            waves: [$this->wave('2026-04-20', '2026-05-06'), $this->wave('2026-04-01', '2026-04-15')],
            regionTargets: [['area' => 'Kab. Cilacap', 'participants' => 30]],
        ), [123, 86, 90, 208, 242]);

        $id = $this->save->create($this->superAdmin, new ExecutionInput(
            'Politeknik Negeri Cilacap', DeliveryMode::Onsite, $trainings, null, WorkRegion::JawaTengah,
            new DateTimeImmutable('2026-05-04'), new DateTimeImmutable('2026-05-08'),
            partnerIds: [$partner], committeeIds: [$admin, $this->superAdmin], logistics: new Logistics('Gedung Uji', localCommitteeCount: 4),
        ), submit: true);

        $stored = $this->stored($id);
        $this->assertSame([123, 86, 90, 208, 242], array_map(fn (Training $training): ?int => $training->enrolment->quota, $stored->trainings));
        $this->assertSame('2026-04-01', $stored->trainings[4]->enrolment->waves[0]->period->start->format('Y-m-d'));
        $this->assertSame('Kampus Uji', $stored->trainings[0]->instructors[0]->institution);
        $this->assertSame(LetterStatus::NotCreated, $stored->letter($partner)->status);
        $this->assertCount(2, $stored->committeeIds);
        $this->assertStringNotContainsString('Uji', (string) json_encode(array_column($this->audit->events, 'context')));
    }

    public function test_nested_rows_point_to_their_own_field(): void
    {
        $training = fn (mixed ...$values): ExecutionInput => $this->input([4 => new TrainingInput($this->gta, $this->themes->seed('VD'), TrainingLevel::Basic, ...$values)]);
        $cases = [
            'trainings.4.waves.2.closes_on' => $training(waves: [2 => $this->wave('2026-04-20', '2026-04-10')]),
            'trainings.4.instructors.1.name' => $training(instructors: [1 => ['name' => null, 'institution' => 'Kampus Uji']]),
            'trainings.4.region_targets.0.participants' => $training(regionTargets: [['area' => 'DIY', 'participants' => null]]),
            'trainings.4.admin_ids.3' => $training(adminIds: [3 => 999]),
            'trainings.4.registration_quota' => $training(registrationQuota: 0),
        ];

        foreach ($cases as $field => $input) {
            $this->assertRejected($field, fn () => $this->save->create($this->superAdmin, $input, submit: false));
        }
    }

    public function test_inactive_employees_cannot_be_newly_assigned_but_may_stay(): void
    {
        $employee = $this->users->seed('999900000000000952');
        $input = fn (?int $id = null): ExecutionInput => new ExecutionInput(
            'Kab. Jepara', DeliveryMode::Online, [new TrainingInput($this->gta, $this->themes->seed('VD'), TrainingLevel::Basic, $id, adminIds: [$employee])], committeeIds: [$employee],
        );
        $id = $this->save->create($this->superAdmin, $input(), submit: false);
        $this->users->setActive($employee, false);

        $this->save->update($this->superAdmin, $id, $input(101), submit: false);
        $this->assertEvents([AuditEventType::ExecutionCreated]);

        $this->assertRejected('committee_ids', fn () => $this->save->create($this->superAdmin, $input(), submit: false));
        $this->assertRejected('trainings.0.admin_ids.0', fn () => $this->save->join($this->superAdmin, $id, $input()->trainings));
        $this->assertRejected('partner_ids', fn () => $this->save->create($this->superAdmin, new ExecutionInput('Kab. Jepara', DeliveryMode::Online, [$this->training()], partnerIds: [99]), submit: false));
    }

    public function test_letter_is_updated_per_partner_even_while_the_plan_is_submitted(): void
    {
        $employee = $this->users->seed('999900000000000953');
        $first = $this->partners->insert(new Partner(null, 'Mitra Uji A', WorkRegion::Diy), $this->superAdmin);
        $second = $this->partners->insert(new Partner(null, 'Mitra Uji B', WorkRegion::Diy), $this->superAdmin);
        $start = new DateTimeImmutable('2026-05-04');
        $id = $this->save->create($this->superAdmin, new ExecutionInput('Kab. Jepara', DeliveryMode::Online, [$this->training()], null, WorkRegion::Diy, $start, $start, [$first, $second]), submit: true);

        $this->letters->handle($this->superAdmin, $id, $second, LetterStatus::Sent, $employee, 'https://contoh.test/spf');
        $this->letters->handle($this->superAdmin, $id, $second, LetterStatus::Sent, $employee, 'https://contoh.test/spf');

        $this->assertSame(LetterStatus::NotCreated, $this->stored($id)->letter($first)->status);
        $this->assertSame($employee, $this->stored($id)->letter($second)->creatorId);
        $this->assertEvents([AuditEventType::ExecutionCreated, AuditEventType::ExecutionPlanSubmitted, AuditEventType::FacilitationLetterUpdated]);
        $this->assertStringNotContainsString('contoh.test', (string) json_encode($this->audit->events));

        $this->assertRejected('partner_ids', fn () => $this->letters->handle($this->superAdmin, $id, 99, LetterStatus::Draft, null, null));
        $this->assertRejected('partner_ids', fn () => $this->letters->handle($this->superAdmin, 99, $first, LetterStatus::Draft, null, null));
        $this->assertRejected('creator_id', fn () => $this->letters->handle($this->superAdmin, $id, $first, LetterStatus::Draft, 999, null));
        $this->assertRejected('letter_url', fn () => $this->letters->handle($this->superAdmin, $id, $first, LetterStatus::Draft, null, 'http://contoh.test'));

        $this->expectException(AccessDenied::class);
        $this->letters->handle($employee, $id, $first, LetterStatus::Draft, null, null);
    }

    public function test_unknown_execution_and_unauthorised_actor_are_rejected(): void
    {
        $this->assertRejected('plan', fn () => $this->review->approve($this->superAdmin, 99));
        $this->assertRejected('placement', fn () => $this->save->join($this->superAdmin, 99, [$this->training()]));

        $employee = $this->users->seed('999900000000000942');
        $attempts = [
            fn () => $this->save->create($employee, $this->input(), submit: false),
            fn () => $this->save->update($employee, 1, $this->input(), submit: false),
            fn () => $this->save->join($employee, 1, []),
            fn () => $this->save->submit($employee, 1),
            fn () => $this->review->approve($employee, 1),
            fn () => $this->review->setTrainingCancelled($employee, 1, 1, true),
        ];

        foreach ($attempts as $attempt) {
            try {
                $attempt();
                $this->fail('Pegawai biasa seharusnya ditolak.');
            } catch (AccessDenied) {
            }
        }

        $this->assertSame([], $this->executions->executions);
    }

    /**
     * @return array{opens_on: DateTimeImmutable, closes_on: DateTimeImmutable, url: string}
     */
    private function wave(string $opensOn, string $closesOn): array
    {
        return ['opens_on' => new DateTimeImmutable($opensOn), 'closes_on' => new DateTimeImmutable($closesOn), 'url' => 'https://contoh.test/daftar'];
    }

    private function approved(string $location = 'Kab. Jepara'): int
    {
        $id = $this->save->create($this->superAdmin, $this->input(location: $location), submit: true);
        $this->review->approve($this->superAdmin, $id);

        return $id;
    }

    /**
     * @param  array<int, TrainingInput>|null  $trainings
     */
    private function input(?array $trainings = null, string $location = 'Kab. Jepara', string $start = '2026-05-04', string $end = '2026-05-08'): ExecutionInput
    {
        return new ExecutionInput(
            $location, DeliveryMode::Onsite, $trainings ?? [$this->training()], null, WorkRegion::JawaTengah,
            new DateTimeImmutable($start), new DateTimeImmutable($end),
        );
    }

    private function training(string $theme = 'VD', string $start = '2026-05-04', string $end = '2026-05-07', ?int $academy = null, ?int $id = null): TrainingInput
    {
        return new TrainingInput($academy ?? $this->gta, $this->themes->seed($theme), TrainingLevel::Basic, $id, null, new DateTimeImmutable($start), new DateTimeImmutable($end));
    }

    private function stored(int $id): Execution
    {
        return $this->executions->executions[$id];
    }

    /**
     * @param  list<AuditEventType>  $expected
     */
    private function assertEvents(array $expected): void
    {
        $this->assertSame($expected, array_column($this->audit->events, 'type'));
    }

    private function assertRejected(string $field, callable $action): void
    {
        try {
            $action();
        } catch (InvalidExecution $exception) {
            $this->assertSame($field, $exception->field(), $exception->getMessage());

            return;
        }

        $this->fail("Seharusnya ditolak pada {$field}.");
    }
}
