<?php

namespace App\Http\Requests;

use App\Application\Execution\ExecutionInput;
use App\Application\Execution\TrainingInput;
use App\Domain\Execution\Certification;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Execution;
use App\Domain\Execution\Logistics;
use App\Domain\Execution\SecureLink;
use App\Domain\Execution\SelectionFlow;
use App\Domain\Execution\ShortText;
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
     * Baris yang seluruhnya kosong berarti tidak diisi, jadi dibuang sebelum diperiksa.
     */
    protected function prepareForValidation(): void
    {
        $trainings = $this->input('trainings');

        if (! is_array($trainings)) {
            return;
        }

        $isFilled = fn (mixed $row): bool => is_array($row) ? array_filter($row, fn (mixed $value): bool => $value !== null && $value !== '') !== [] : $row !== null && $row !== '';

        foreach ($trainings as $key => $training) {
            foreach (['admin_ids', 'instructors', 'waves', 'region_targets'] as $field) {
                if (is_array($training) && is_array($training[$field] ?? null)) {
                    $trainings[$key][$field] = array_filter($training[$field], $isFilled);
                }
            }
        }

        $this->merge(['trainings' => $trainings]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $shortText = ['nullable', 'string', 'max:'.ShortText::MAX_LENGTH];
        $link = ['nullable', 'string', 'max:'.SecureLink::MAX_LENGTH];
        $date = ['nullable', 'date_format:Y-m-d', 'after_or_equal:2020-01-01', 'before:2101-01-01'];

        return [
            ...($this->joinTarget() !== null ? [] : [
                'location' => ['required', 'string', 'max:'.Execution::MAX_LOCATION],
                'location_batch' => ['nullable', 'integer', 'between:1,999'],
                'region' => ['nullable', Rule::enum(WorkRegion::class)],
                'delivery_mode' => ['required', Rule::enum(DeliveryMode::class)],
                'period_start' => $date,
                'period_end' => $date,
                'partner_ids' => ['array', 'max:50'],
                'partner_ids.*' => ['integer'],
                'committee_ids' => ['array', 'max:200'],
                'committee_ids.*' => ['integer'],
                'training_venue' => $shortText,
                'opening_venue' => $shortText,
                'local_committee_count' => ['nullable', 'integer', 'between:0,1000'],
                'catering_provider' => $shortText,
                'lodging_provider' => $shortText,
            ]),
            'action' => ['required', Rule::in(['draft', 'submit'])],
            'trainings' => ['required', 'array', 'min:1', 'max:'.self::MAX_TRAININGS],
            'trainings.*' => ['array'],
            'trainings.*.id' => ['nullable', 'integer'],
            'trainings.*.academy_id' => ['required', 'integer'],
            'trainings.*.theme_id' => ['required', 'integer'],
            'trainings.*.level' => ['required', Rule::enum(TrainingLevel::class)],
            'trainings.*.batch' => ['nullable', 'integer', 'between:1,999'],
            'trainings.*.starts_on' => $date,
            'trainings.*.ends_on' => $date,
            'trainings.*.target_participants' => ['nullable', 'integer', 'between:1,1000000'],
            'trainings.*.training_hours' => ['nullable', 'integer', 'between:1,10000'],
            'trainings.*.syllabus_url' => $link,
            'trainings.*.method' => ['required', Rule::enum(TrainingMethod::class)],
            'trainings.*.audience' => ['required', Rule::enum(TrainingAudience::class)],
            'trainings.*.zoning' => ['required', Rule::enum(TrainingZoning::class)],
            'trainings.*.selection_flow' => ['required', Rule::enum(SelectionFlow::class)],
            'trainings.*.has_mid_test' => ['required', 'boolean'],
            'trainings.*.hours_in_syllabus' => ['required', 'boolean'],
            'trainings.*.certification' => ['required', Rule::enum(Certification::class)],
            'trainings.*.certification_body' => ['nullable', 'string', 'max:'.TrainingTerms::MAX_CERTIFICATION_BODY],
            'trainings.*.certificate_shows_score' => ['required', 'boolean'],
            'trainings.*.registration_quota' => ['nullable', 'integer', 'between:1,1000000'],
            'trainings.*.participant_list_url' => $link,
            'trainings.*.admin_ids' => ['array', 'max:20'],
            'trainings.*.admin_ids.*' => ['integer'],
            'trainings.*.instructors' => ['array', 'max:50'],
            'trainings.*.instructors.*' => ['array'],
            'trainings.*.instructors.*.name' => $shortText,
            'trainings.*.instructors.*.institution' => $shortText,
            'trainings.*.waves' => ['array', 'max:20'],
            'trainings.*.waves.*' => ['array'],
            'trainings.*.waves.*.opens_on' => $date,
            'trainings.*.waves.*.closes_on' => $date,
            'trainings.*.waves.*.url' => $link,
            'trainings.*.region_targets' => ['array', 'max:50'],
            'trainings.*.region_targets.*' => ['array'],
            'trainings.*.region_targets.*.area' => $shortText,
            'trainings.*.region_targets.*.participants' => ['nullable', 'integer', 'between:1,1000000'],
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
            'trainings' => 'pelatihan', 'trainings.*.academy_id' => 'akademi', 'trainings.*.theme_id' => 'tema',
            'trainings.*.level' => 'level', 'trainings.*.batch' => 'batch', 'trainings.*.starts_on' => 'tanggal mulai',
            'trainings.*.ends_on' => 'tanggal selesai', 'trainings.*.target_participants' => 'target peserta',
            'trainings.*.training_hours' => 'JP', 'trainings.*.syllabus_url' => 'silabus',
            'trainings.*.certification_body' => 'LSP',
            'partner_ids' => 'mitra penerima SPF', 'committee_ids' => 'panitia balai', 'training_venue' => 'tempat pelatihan',
            'opening_venue' => 'tempat pembukaan', 'local_committee_count' => 'jumlah panitia daerah',
            'catering_provider' => 'penyedia katering', 'lodging_provider' => 'penyedia penginapan',
            'trainings.*.registration_quota' => 'kuota pendaftar', 'trainings.*.participant_list_url' => 'tautan daftar peserta',
            'trainings.*.admin_ids.*' => 'admin utama', 'trainings.*.instructors.*.name' => 'nama pengajar',
            'trainings.*.instructors.*.institution' => 'institusi', 'trainings.*.waves.*.opens_on' => 'tanggal buka',
            'trainings.*.waves.*.closes_on' => 'tanggal tutup', 'trainings.*.waves.*.url' => 'tautan pendaftaran',
            'trainings.*.region_targets.*.area' => 'wilayah', 'trainings.*.region_targets.*.participants' => 'jumlah peserta',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'trainings.*.theme_id' => 'Pilih tema dari daftar.',
            'trainings.*.admin_ids.*' => 'Pilih admin utama dari daftar.',
            'partner_ids.*' => 'Pilih mitra dari daftar.',
            'committee_ids.*' => 'Pilih panitia dari daftar.',
        ];
    }

    /**
     * Pelaksanaan tujuan bila pengguna menambahkan pelatihan ke pelaksanaan yang sudah ada.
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
            partnerIds: $this->ids('partner_ids'),
            committeeIds: $this->ids('committee_ids'),
            logistics: new Logistics(
                trainingVenue: $this->string('training_venue')->toString(),
                openingVenue: $this->string('opening_venue')->toString(),
                localCommitteeCount: $this->number($this->input('local_committee_count')),
                cateringProvider: $this->string('catering_provider')->toString(),
                lodgingProvider: $this->string('lodging_provider')->toString(),
            ),
        );
    }

    /**
     * @return array<int, TrainingInput>
     */
    public function trainings(): array
    {
        /** @var array<int, array<string, mixed>> $rows */
        $rows = $this->validated('trainings');

        return array_map(fn (array $row): TrainingInput => new TrainingInput(
            academyId: (int) $row['academy_id'],
            themeId: (int) $row['theme_id'],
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
            registrationQuota: $this->number($row['registration_quota'] ?? null),
            participantListUrl: $row['participant_list_url'] ?? null,
            adminIds: array_map(intval(...), $row['admin_ids'] ?? []),
            instructors: array_map(fn (array $item): array => ['name' => $item['name'] ?? null, 'institution' => $item['institution'] ?? null], $row['instructors'] ?? []),
            waves: array_map(fn (array $item): array => [
                'opens_on' => $this->day($item['opens_on'] ?? null), 'closes_on' => $this->day($item['closes_on'] ?? null), 'url' => $item['url'] ?? null,
            ], $row['waves'] ?? []),
            regionTargets: array_map(fn (array $item): array => ['area' => $item['area'] ?? null, 'participants' => $this->number($item['participants'] ?? null)], $row['region_targets'] ?? []),
        ), $rows);
    }

    /**
     * @return list<int>
     */
    private function ids(string $field): array
    {
        /** @var array<int, int|string> $ids */
        $ids = $this->validated($field) ?? [];

        return array_values(array_map(intval(...), $ids));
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
