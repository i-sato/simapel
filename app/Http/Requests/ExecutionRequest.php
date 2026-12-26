<?php

namespace App\Http\Requests;

use App\Application\Execution\ExecutionInput;
use App\Application\Execution\TrainingInput;
use App\Domain\Execution\Certification;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Execution;
use App\Domain\Execution\SelectionFlow;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingAudience;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingMethod;
use App\Domain\Execution\TrainingTerms;
use App\Domain\Execution\TrainingZoning;
use App\Domain\Shared\WorkRegion;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Isian pelaksanaan beserta pelatihannya. Saat bergabung ke pelaksanaan lain,
 * waktu dan lokasi mengikuti tujuan sehingga hanya pelatihan yang diperiksa.
 */
final class ExecutionRequest extends FormRequest
{
    private const SEPARATE = 'terpisah';

    private const MAX_TRAININGS = 30;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $date = ['nullable', 'date_format:Y-m-d', 'after_or_equal:2020-01-01', 'before:2101-01-01'];

        return [
            ...($this->joinTarget() !== null ? [] : [
                'location' => ['required', 'string', 'max:'.Execution::MAX_LOCATION],
                'location_batch' => ['nullable', 'integer', 'between:1,999'],
                'region' => ['nullable', Rule::enum(WorkRegion::class)],
                'delivery_mode' => ['required', Rule::enum(DeliveryMode::class)],
                'period_start' => $date,
                'period_end' => $date,
            ]),
            'action' => ['required', Rule::in(['draft', 'submit'])],
            'trainings' => ['required', 'array', 'min:1', 'max:'.self::MAX_TRAININGS],
            'trainings.*' => ['array'],
            'trainings.*.id' => ['nullable', 'integer'],
            'trainings.*.academy_id' => ['required', 'integer'],
            'trainings.*.theme' => ['required', 'string', 'max:'.Training::MAX_THEME],
            'trainings.*.level' => ['required', Rule::enum(TrainingLevel::class)],
            'trainings.*.batch' => ['nullable', 'integer', 'between:1,999'],
            'trainings.*.starts_on' => $date,
            'trainings.*.ends_on' => $date,
            'trainings.*.target_participants' => ['nullable', 'integer', 'between:1,1000000'],
            'trainings.*.training_hours' => ['nullable', 'integer', 'between:1,10000'],
            'trainings.*.syllabus_url' => ['nullable', 'string', 'max:'.Training::MAX_URL],
            'trainings.*.method' => ['required', Rule::enum(TrainingMethod::class)],
            'trainings.*.audience' => ['required', Rule::enum(TrainingAudience::class)],
            'trainings.*.zoning' => ['required', Rule::enum(TrainingZoning::class)],
            'trainings.*.selection_flow' => ['required', Rule::enum(SelectionFlow::class)],
            'trainings.*.has_mid_test' => ['required', 'boolean'],
            'trainings.*.hours_in_syllabus' => ['required', 'boolean'],
            'trainings.*.certification' => ['required', Rule::enum(Certification::class)],
            'trainings.*.certification_body' => ['nullable', 'string', 'max:'.TrainingTerms::MAX_CERTIFICATION_BODY],
            'trainings.*.certificate_shows_score' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'location' => 'lokasi', 'location_batch' => 'batch lokasi', 'region' => 'wilayah',
            'delivery_mode' => 'mode penyelenggaraan', 'period_start' => 'tanggal mulai', 'period_end' => 'tanggal selesai',
            'trainings' => 'pelatihan', 'trainings.*.academy_id' => 'akademi', 'trainings.*.theme' => 'tema',
            'trainings.*.level' => 'level', 'trainings.*.batch' => 'batch', 'trainings.*.starts_on' => 'tanggal mulai',
            'trainings.*.ends_on' => 'tanggal selesai', 'trainings.*.target_participants' => 'target peserta',
            'trainings.*.training_hours' => 'JP', 'trainings.*.syllabus_url' => 'silabus',
            'trainings.*.certification_body' => 'LSP',
        ];
    }

    /**
     * Pelaksanaan tujuan bila pengguna memilih gabung.
     */
    public function joinTarget(): ?int
    {
        $placement = $this->input('placement');

        return $this->isMethod('POST') && is_string($placement) && ctype_digit($placement) ? (int) $placement : null;
    }

    public function wantsSeparate(): bool
    {
        return $this->input('placement') === self::SEPARATE;
    }

    public function wantsSubmission(): bool
    {
        return $this->input('action') === 'submit';
    }

    public function toInput(): ExecutionInput
    {
        return new ExecutionInput(
            location: $this->string('location')->toString(),
            mode: DeliveryMode::from($this->string('delivery_mode')->toString()),
            trainings: $this->trainings(),
            locationBatch: $this->number($this->input('location_batch')),
            region: WorkRegion::tryFrom($this->string('region')->toString()),
            periodStart: $this->day($this->input('period_start')),
            periodEnd: $this->day($this->input('period_end')),
        );
    }

    /**
     * @return array<int, TrainingInput>
     */
    public function trainings(): array
    {
        /** @var array<int, array<string, string|null>> $rows */
        $rows = $this->validated('trainings');

        return array_map(fn (array $row): TrainingInput => new TrainingInput(
            academyId: (int) $row['academy_id'],
            theme: (string) $row['theme'],
            level: TrainingLevel::from((string) $row['level']),
            id: $this->number($row['id'] ?? null),
            batch: $this->number($row['batch'] ?? null),
            startsOn: $this->day($row['starts_on'] ?? null),
            endsOn: $this->day($row['ends_on'] ?? null),
            targetParticipants: $this->number($row['target_participants'] ?? null),
            hours: $this->number($row['training_hours'] ?? null),
            syllabusUrl: $row['syllabus_url'] ?? null,
            terms: new TrainingTerms(
                method: TrainingMethod::from((string) $row['method']),
                audience: TrainingAudience::from((string) $row['audience']),
                zoning: TrainingZoning::from((string) $row['zoning']),
                selectionFlow: SelectionFlow::from((string) $row['selection_flow']),
                hasMidTest: (bool) $row['has_mid_test'],
                hoursInSyllabus: (bool) $row['hours_in_syllabus'],
                certification: Certification::from((string) $row['certification']),
                certificationBody: $row['certification_body'] ?? null,
                certificateShowsScore: (bool) $row['certificate_shows_score'],
            ),
        ), $rows);
    }

    private function number(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    private function day(mixed $value): ?CarbonImmutable
    {
        return is_string($value) && $value !== '' ? new CarbonImmutable($value) : null;
    }
}
