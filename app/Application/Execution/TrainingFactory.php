<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\FiscalYear\Contracts\AcademyRepository;
use App\Application\Theme\Contracts\ThemeRepository;
use App\Domain\Execution\Execution;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\Training;
use App\Domain\FiscalYear\FiscalYear;

/**
 * Mengubah isian menjadi pelatihan dan memastikan akademi, tema, serta admin utamanya dapat dipilih.
 */
final readonly class TrainingFactory
{
    public function __construct(private AcademyRepository $academies, private ThemeRepository $themes, private AssignmentGuard $assignments) {}

    /**
     * @param  array<int, TrainingInput>  $inputs
     * @param  Execution|null  $current  Pelatihan lama boleh tetap memakai akademi, tema, dan admin yang sudah nonaktif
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
        $usedThemes = array_column($current === null ? [] : $current->trainings, 'themeId');
        $assigned = array_merge(...array_column($current === null ? [] : $current->trainings, 'adminIds'));
        $trainings = [];

        foreach ($inputs as $key => $input) {
            try {
                $academy = $academies[$input->academyId]
                    ?? throw new InvalidExecution('Pilih akademi dari '.$fiscalYear->label().'.', 'academy_id');

                if (! $academy->isActive && ! in_array($academy->id, $alreadyUsed, true)) {
                    throw new InvalidExecution(sprintf('%s sudah nonaktif pada %s.', $academy->code, $fiscalYear->label()), 'academy_id');
                }

                $theme = $this->themes->find($input->themeId) ?? throw new InvalidExecution('Pilih tema dari daftar.', 'theme_id');

                if (! $theme->isActive && ! in_array($theme->id, $usedThemes, true)) {
                    throw new InvalidExecution(sprintf('Tema %s sudah nonaktif.', $theme->name), 'theme_id');
                }

                foreach ($input->adminIds as $index => $adminId) {
                    $this->assignments->ensureEmployee($adminId, $assigned, "admin_ids.{$index}");
                }

                $trainings[$key] = $input->toTraining($theme->name);
            } catch (InvalidExecution $invalid) {
                throw $invalid->under("trainings.{$key}");
            }
        }

        return $trainings;
    }
}
