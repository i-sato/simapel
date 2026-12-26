<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\Training;
use App\Domain\FiscalYear\FiscalYear;

/**
 * Mengubah isian menjadi pelatihan dan memastikan akademinya milik tahun anggaran pelaksanaan.
 */
final readonly class TrainingFactory
{
    public function __construct(private AcademyRepository $academies) {}

    /**
     * @param  array<int, TrainingInput>  $inputs
     * @param  Execution|null  $current  Pelatihan lama boleh tetap memakai akademi yang sudah nonaktif
     * @return array<int, Training>
     *
     * @throws InvalidExecution
     */
    public function make(array $inputs, FiscalYear $fiscalYear, ?Execution $current = null): array
    {
        $academies = [];

        foreach ($this->academies->ofFiscalYear((int) $fiscalYear->id) as $academy) {
            $academies[(int) $academy->id] = $academy;
        }

        $alreadyUsed = array_column($current === null ? [] : $current->trainings, 'academyId');
        $trainings = [];

        foreach ($inputs as $key => $input) {
            try {
                $academy = $academies[$input->academyId]
                    ?? throw new InvalidExecution('Pilih akademi dari '.$fiscalYear->label().'.', 'academy_id');

                if (! $academy->isActive && ! in_array($academy->id, $alreadyUsed, true)) {
                    throw new InvalidExecution(sprintf('%s sudah nonaktif pada %s.', $academy->code, $fiscalYear->label()), 'academy_id');
                }

                $trainings[$key] = $input->toTraining();
            } catch (InvalidExecution $invalid) {
                throw $invalid->under("trainings.{$key}");
            }
        }

        return $trainings;
    }
}
