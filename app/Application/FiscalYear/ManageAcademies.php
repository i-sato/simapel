<?php

declare(strict_types=1);

namespace App\Application\FiscalYear;

use App\Application\Audit\Contracts\AuditTrail;
use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Application\FiscalYear\Contracts\FiscalYearRepository;
use App\Application\Shared\Contracts\Transaction;
use App\Application\Shared\Exceptions\AccessDenied;
use App\Application\Shared\SuperAdminGuard;
use App\Domain\Audit\AuditEvent;
use App\Domain\Audit\AuditEventType;
use App\Domain\FiscalYear\Academy;
use App\Domain\FiscalYear\InvalidAcademy;

/**
 * Super Admin mengelola akademi pada satu tahun anggaran. Akademi yang sudah
 * dipakai pelatihan hanya dapat dinonaktifkan, tidak dihapus.
 */
final readonly class ManageAcademies
{
    public function __construct(
        private SuperAdminGuard $guard,
        private FiscalYearRepository $fiscalYears,
        private AcademyRepository $academies,
        private AuditTrail $audit,
        private Transaction $transaction,
    ) {}

    /**
     * @throws AccessDenied|InvalidAcademy
     */
    public function add(int $actorId, int $fiscalYearId, string $code, ?string $name, ?string $onboardingCriterion): int
    {
        $this->guard->ensure($actorId);

        return $this->transaction->run(function () use ($actorId, $fiscalYearId, $code, $name, $onboardingCriterion): int {
            if ($this->fiscalYears->find($fiscalYearId) === null) {
                throw new InvalidAcademy('Tahun anggaran tidak ditemukan.', 'code');
            }

            $academy = new Academy(null, $fiscalYearId, $code, $name, onboardingCriterion: $onboardingCriterion);
            $this->ensureCodeIsFree($academy);
            $id = $this->academies->insert($academy, $actorId);
            $this->record(AuditEventType::AcademyCreated, $actorId, $id, $academy, 'ditambahkan');

            return $id;
        });
    }

    /**
     * @throws AccessDenied|InvalidAcademy
     */
    public function describe(int $actorId, int $academyId, string $code, ?string $name, ?string $onboardingCriterion): void
    {
        $this->change($actorId, $academyId, 'diubah', fn (Academy $current): Academy => $current->describe($code, $name, $onboardingCriterion));
    }

    /**
     * @throws AccessDenied|InvalidAcademy
     */
    public function setActive(int $actorId, int $academyId, bool $active): void
    {
        $this->change($actorId, $academyId, $active ? 'diaktifkan' : 'dinonaktifkan', fn (Academy $current): Academy => $current->withActive($active));
    }

    /**
     * @throws AccessDenied|InvalidAcademy
     */
    public function remove(int $actorId, int $academyId): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $academyId): void {
            $academy = $this->get($academyId);

            if ($this->academies->usageCount($academyId) > 0) {
                throw new InvalidAcademy(sprintf('%s sudah dipakai pelatihan atau target PK. Nonaktifkan bila tidak dipakai lagi.', $academy->code), 'academy');
            }

            $this->academies->delete($academyId);
            $this->record(AuditEventType::AcademyDeleted, $actorId, $academyId, $academy, 'dihapus');
        });
    }

    /**
     * @param  callable(Academy): Academy  $change
     */
    private function change(int $actorId, int $academyId, string $verb, callable $change): void
    {
        $this->guard->ensure($actorId);

        $this->transaction->run(function () use ($actorId, $academyId, $verb, $change): void {
            $current = $this->get($academyId);
            $updated = $change($current);

            if ($updated == $current) {
                return;
            }

            $this->ensureCodeIsFree($updated);
            $this->academies->update($updated, $actorId);
            $this->record(AuditEventType::AcademyUpdated, $actorId, $academyId, $updated, $verb);
        });
    }

    private function get(int $academyId): Academy
    {
        return $this->academies->find($academyId) ?? throw new InvalidAcademy('Akademi tidak ditemukan.', 'academy');
    }

    private function ensureCodeIsFree(Academy $academy): void
    {
        foreach ($this->academies->ofFiscalYear($academy->fiscalYearId) as $other) {
            if ($other->id !== $academy->id && $other->hasCode($academy->code)) {
                throw new InvalidAcademy(sprintf('%s sudah ada pada tahun anggaran ini.', $other->code), 'code');
            }
        }
    }

    private function record(AuditEventType $type, int $actorId, int $academyId, Academy $academy, string $verb): void
    {
        $this->audit->record(new AuditEvent(
            type: $type,
            description: sprintf('Akademi %s %s.', $academy->code, $verb),
            actorId: $actorId,
            subjectType: 'academy',
            subjectId: $academyId,
            context: ['code' => $academy->code, 'name' => $academy->name, 'onboarding_criterion' => $academy->onboardingCriterion, 'is_active' => $academy->isActive, 'fiscal_year_id' => $academy->fiscalYearId],
        ));
    }
}
