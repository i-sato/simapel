<?php

namespace App\View;

use App\Domain\Execution\TrainingTerms;
use App\Models\TrainingRecord;

/**
 * Nilai satu baris pelatihan pada formulir, seluruhnya berupa teks isian HTML.
 */
final class TrainingFormRow
{
    /**
     * @return array<string, string> Baris kosong dengan nilai awal ketentuan
     */
    public static function blank(): array
    {
        $terms = new TrainingTerms;

        return [
            'id' => '', 'academy_id' => '', 'theme' => '', 'level' => '', 'batch' => '', 'starts_on' => '', 'ends_on' => '',
            'target_participants' => '', 'training_hours' => '', 'syllabus_url' => '',
            'method' => $terms->method->value,
            'audience' => $terms->audience->value,
            'zoning' => $terms->zoning->value,
            'selection_flow' => $terms->selectionFlow->value,
            'has_mid_test' => $terms->hasMidTest ? '1' : '0',
            'hours_in_syllabus' => $terms->hoursInSyllabus ? '1' : '0',
            'certification' => $terms->certification->value,
            'certification_body' => '',
            'certificate_shows_score' => $terms->certificateShowsScore ? '1' : '0',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function fromRecord(TrainingRecord $training): array
    {
        return [
            'id' => (string) $training->id,
            'academy_id' => (string) $training->academy_id,
            'theme' => $training->theme,
            'level' => $training->level->value,
            'batch' => (string) $training->batch,
            'starts_on' => (string) $training->starts_on?->format('Y-m-d'),
            'ends_on' => (string) $training->ends_on?->format('Y-m-d'),
            'target_participants' => (string) $training->target_participants,
            'training_hours' => (string) $training->training_hours,
            'syllabus_url' => (string) $training->syllabus_url,
            'method' => $training->method->value,
            'audience' => $training->audience->value,
            'zoning' => $training->zoning->value,
            'selection_flow' => $training->selection_flow->value,
            'has_mid_test' => $training->has_mid_test ? '1' : '0',
            'hours_in_syllabus' => $training->hours_in_syllabus ? '1' : '0',
            'certification' => $training->certification->value,
            'certification_body' => (string) $training->certification_body,
            'certificate_shows_score' => $training->certificate_shows_score ? '1' : '0',
        ];
    }

    /**
     * Isian yang dikirim ulang setelah galat. Kunci asing dan nilai bukan teks diabaikan.
     *
     * @return array<string, string>
     */
    public static function fromInput(mixed $input): array
    {
        $row = self::blank();

        foreach (is_array($input) ? $input : [] as $key => $value) {
            if (isset($row[$key]) && is_scalar($value)) {
                $row[$key] = (string) $value;
            }
        }

        return $row;
    }
}
