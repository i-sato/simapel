<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\OptionalPeriod;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingTerms;
use DateTimeImmutable;

final readonly class TrainingInput
{
    /**
     * @param  int|null  $id  Null untuk pelatihan baru
     */
    public function __construct(
        public int $academyId,
        public string $theme,
        public TrainingLevel $level,
        public ?int $id = null,
        public ?int $batch = null,
        public ?DateTimeImmutable $startsOn = null,
        public ?DateTimeImmutable $endsOn = null,
        public ?int $targetParticipants = null,
        public ?int $hours = null,
        public ?string $syllabusUrl = null,
        public TrainingTerms $terms = new TrainingTerms,
    ) {}

    /**
     * @throws InvalidExecution
     */
    public function toTraining(): Training
    {
        return new Training(
            id: $this->id,
            academyId: $this->academyId,
            theme: $this->theme,
            level: $this->level,
            batch: $this->batch,
            dates: OptionalPeriod::from($this->startsOn, $this->endsOn, 'starts_on', 'ends_on'),
            targetParticipants: $this->targetParticipants,
            hours: $this->hours,
            syllabusUrl: $this->syllabusUrl,
            terms: $this->terms,
        );
    }
}
