<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Domain\Execution\Enrolment;
use App\Domain\Execution\Instructor;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\OptionalPeriod;
use App\Domain\Execution\RegionTarget;
use App\Domain\Execution\RegistrationWave;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingTerms;
use DateTimeImmutable;

final readonly class TrainingInput
{
    /**
     * @param  int|null  $id  Null untuk pelatihan baru
     * @param  array<int, int>  $adminIds
     * @param  array<int, array{name: ?string, institution: ?string}>  $instructors
     * @param  array<int, array{opens_on: ?DateTimeImmutable, closes_on: ?DateTimeImmutable, url: ?string}>  $waves
     * @param  array<int, array{area: ?string, participants: ?int}>  $regionTargets
     */
    public function __construct(
        public int $academyId,
        public int $themeId,
        public TrainingLevel $level,
        public ?int $id = null,
        public ?int $batch = null,
        public ?DateTimeImmutable $startsOn = null,
        public ?DateTimeImmutable $endsOn = null,
        public ?int $targetParticipants = null,
        public ?int $hours = null,
        public ?string $syllabusUrl = null,
        public TrainingTerms $terms = new TrainingTerms,
        public ?int $registrationQuota = null,
        public ?string $participantListUrl = null,
        public array $adminIds = [],
        public array $instructors = [],
        public array $waves = [],
        public array $regionTargets = [],
    ) {}

    /**
     * @param  string  $theme  Nama tema untuk $themeId
     *
     * @throws InvalidExecution
     */
    public function toTraining(string $theme): Training
    {
        return new Training(
            id: $this->id,
            academyId: $this->academyId,
            themeId: $this->themeId,
            theme: $theme,
            level: $this->level,
            batch: $this->batch,
            dates: OptionalPeriod::from($this->startsOn, $this->endsOn, 'starts_on', 'ends_on'),
            targetParticipants: $this->targetParticipants,
            hours: $this->hours,
            syllabusUrl: $this->syllabusUrl,
            terms: $this->terms,
            enrolment: new Enrolment(
                quota: $this->registrationQuota,
                waves: $this->each($this->waves, 'waves', fn (array $row): RegistrationWave => RegistrationWave::between($row['opens_on'], $row['closes_on'], $row['url'])),
                regionTargets: $this->each($this->regionTargets, 'region_targets', fn (array $row): RegionTarget => new RegionTarget($row['area'], $row['participants'])),
                participantListUrl: $this->participantListUrl,
            ),
            adminIds: $this->adminIds,
            instructors: $this->each($this->instructors, 'instructors', fn (array $row): Instructor => new Instructor($row['name'], $row['institution'])),
        );
    }

    /**
     * Galat pada satu baris menunjuk isian baris tersebut, mis. "waves.1.closes_on".
     *
     * @template TRow of array
     * @template TValue
     *
     * @param  array<int, TRow>  $rows
     * @param  callable(TRow): TValue  $make
     * @return list<TValue>
     *
     * @throws InvalidExecution
     */
    private function each(array $rows, string $field, callable $make): array
    {
        $values = [];

        foreach ($rows as $key => $row) {
            try {
                $values[] = $make($row);
            } catch (InvalidExecution $invalid) {
                throw $invalid->under("{$field}.{$key}");
            }
        }

        return $values;
    }
}
