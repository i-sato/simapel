<?php

namespace App\View;

use App\Domain\Execution\TrainingTerms;
use App\Models\InstructorRecord;
use App\Models\RegionTargetRecord;
use App\Models\RegistrationWaveRecord;
use App\Models\TrainingRecord;
use App\Models\User;

/**
 * Nilai satu pelatihan pada formulir. Isinya teks isian HTML atau daftar barisnya.
 */
final class TrainingFormRow
{
    private const ROWS = [
        'admin_ids' => '',
        'instructors' => ['name' => '', 'institution' => ''],
        'waves' => ['opens_on' => '', 'closes_on' => '', 'url' => ''],
        'region_targets' => ['area' => '', 'participants' => ''],
    ];

    /**
     * Satu baris kosong untuk isian berulang.
     *
     * @return string|array<string, string>
     */
    public static function blankOf(string $field): string|array
    {
        return self::ROWS[$field] ?? '';
    }

    /**
     * @return array<string, string|array<int, mixed>> Pelatihan kosong dengan nilai awal ketentuan
     */
    public static function blank(): array
    {
        $terms = new TrainingTerms;

        return [
            'id' => '', 'academy_id' => '', 'theme_id' => '', 'level' => '', 'batch' => '', 'starts_on' => '', 'ends_on' => '',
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
            'registration_quota' => '', 'participant_list_url' => '',
            ...array_map(fn (): array => [], self::ROWS),
        ];
    }

    /**
     * @return array<string, string|array<int, mixed>>
     */
    public static function fromRecord(TrainingRecord $training): array
    {
        return [
            'id' => (string) $training->id,
            'academy_id' => (string) $training->academy_id,
            'theme_id' => (string) $training->theme_id,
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
            'registration_quota' => (string) $training->registration_quota,
            'participant_list_url' => (string) $training->participant_list_url,
            'admin_ids' => $training->admins->map(fn (User $admin): string => (string) $admin->id)->all(),
            'instructors' => $training->instructors->map(fn (InstructorRecord $instructor): array => [
                'name' => $instructor->name, 'institution' => (string) $instructor->institution,
            ])->all(),
            'waves' => $training->waves->map(fn (RegistrationWaveRecord $wave): array => [
                'opens_on' => $wave->opens_on->format('Y-m-d'), 'closes_on' => $wave->closes_on->format('Y-m-d'), 'url' => (string) $wave->url,
            ])->all(),
            'region_targets' => $training->regionTargets->map(fn (RegionTargetRecord $target): array => [
                'area' => $target->area, 'participants' => (string) $target->participants,
            ])->all(),
        ];
    }

    /**
     * Isian yang dikirim ulang setelah galat. Kunci asing dan nilai bukan teks diabaikan.
     *
     * @return array<string, string|array<int, mixed>>
     */
    public static function fromInput(mixed $input): array
    {
        $row = self::blank();

        foreach (is_array($input) ? $input : [] as $key => $value) {
            if (isset(self::ROWS[$key])) {
                $row[$key] = self::rowsFrom($value, self::ROWS[$key]);
            } elseif (isset($row[$key]) && is_scalar($value)) {
                $row[$key] = (string) $value;
            }
        }

        return $row;
    }

    /**
     * Kunci baris dipertahankan karena pesan galat menunjuk ke kunci tersebut.
     *
     * @param  string|array<string, string>  $blank
     * @return array<int, mixed>
     */
    private static function rowsFrom(mixed $input, string|array $blank): array
    {
        $text = fn (mixed $value): string => is_scalar($value) ? (string) $value : '';
        $rows = array_filter(is_array($input) ? $input : [], is_int(...), ARRAY_FILTER_USE_KEY);

        return array_map(fn (mixed $item): string|array => is_array($blank)
            ? array_map($text, [...$blank, ...array_intersect_key(is_array($item) ? $item : [], $blank)])
            : $text($item), $rows);
    }
}
