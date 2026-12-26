<?php

namespace App\Models;

use App\Domain\Accountability\Completeness;
use App\Domain\Accountability\Evidence;
use App\Domain\Execution\Certification;
use App\Domain\Execution\SelectionFlow;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingAudience;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingMethod;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Execution\TrainingZoning;
use App\Domain\Result\ParticipantResult;
use App\Domain\Shared\DateRange;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Persistensi pelatihan. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property int $execution_id
 * @property int $academy_id
 * @property int $theme_id
 * @property-read string $theme Nama tema dari daftar tema
 * @property TrainingLevel $level
 * @property int|null $batch
 * @property CarbonImmutable|null $starts_on
 * @property CarbonImmutable|null $ends_on
 * @property int|null $target_participants
 * @property int|null $training_hours
 * @property string|null $syllabus_url
 * @property TrainingMethod $method
 * @property TrainingAudience $audience
 * @property TrainingZoning $zoning
 * @property SelectionFlow $selection_flow
 * @property bool $has_mid_test
 * @property bool $hours_in_syllabus
 * @property Certification $certification
 * @property string|null $certification_body
 * @property bool $certificate_shows_score
 * @property CarbonImmutable|null $cancelled_at
 * @property int|null $registration_quota
 * @property string|null $participant_list_url
 * @property-read Collection<int, User> $admins
 * @property-read Collection<int, InstructorRecord> $instructors
 * @property-read Collection<int, RegistrationWaveRecord> $waves
 * @property-read Collection<int, RegionTargetRecord> $regionTargets
 * @property-read Collection<int, EvidenceRecord> $evidences
 * @property-read TrainingResultRecord|null $result
 * @property-read ExecutionRecord $execution
 * @property-read AcademyRecord $academy
 * @property-read ThemeRecord $themeRecord
 */
#[Fillable([
    'execution_id', 'academy_id', 'theme_id', 'level', 'batch', 'starts_on', 'ends_on', 'target_participants',
    'training_hours', 'syllabus_url', 'method', 'audience', 'zoning', 'selection_flow', 'has_mid_test',
    'hours_in_syllabus', 'certification', 'certification_body', 'certificate_shows_score', 'cancelled_at',
    'registration_quota', 'participant_list_url',
])]
class TrainingRecord extends Model
{
    protected $table = 'trainings';

    /** Nama tema tampil di mana pun pelatihan ditampilkan. */
    protected $with = ['themeRecord'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => TrainingLevel::class,
            'starts_on' => 'immutable_date:Y-m-d',
            'ends_on' => 'immutable_date:Y-m-d',
            'method' => TrainingMethod::class,
            'audience' => TrainingAudience::class,
            'zoning' => TrainingZoning::class,
            'selection_flow' => SelectionFlow::class,
            'has_mid_test' => 'boolean',
            'hours_in_syllabus' => 'boolean',
            'certification' => Certification::class,
            'certificate_shows_score' => 'boolean',
            'cancelled_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<ExecutionRecord, $this>
     */
    public function execution(): BelongsTo
    {
        return $this->belongsTo(ExecutionRecord::class, 'execution_id');
    }

    /**
     * @return BelongsTo<AcademyRecord, $this>
     */
    public function academy(): BelongsTo
    {
        return $this->belongsTo(AcademyRecord::class, 'academy_id');
    }

    /**
     * @return BelongsTo<ThemeRecord, $this>
     */
    public function themeRecord(): BelongsTo
    {
        return $this->belongsTo(ThemeRecord::class, 'theme_id');
    }

    /**
     * @return Attribute<string, never>
     */
    protected function theme(): Attribute
    {
        return Attribute::get(fn (): string => $this->themeRecord->name);
    }

    /**
     * Admin utama Digitalent.
     *
     * @return BelongsToMany<User, $this>
     */
    public function admins(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'training_admins', 'training_id', 'user_id')->orderBy('name');
    }

    /**
     * @return HasMany<InstructorRecord, $this>
     */
    public function instructors(): HasMany
    {
        return $this->hasMany(InstructorRecord::class, 'training_id')->orderBy('id');
    }

    /**
     * @return HasMany<RegistrationWaveRecord, $this>
     */
    public function waves(): HasMany
    {
        return $this->hasMany(RegistrationWaveRecord::class, 'training_id')->orderBy('opens_on')->orderBy('closes_on')->orderBy('id');
    }

    /**
     * @return HasMany<RegionTargetRecord, $this>
     */
    public function regionTargets(): HasMany
    {
        return $this->hasMany(RegionTargetRecord::class, 'training_id')->orderBy('id');
    }

    /**
     * Bukti khusus pelatihan ini.
     *
     * @return HasMany<EvidenceRecord, $this>
     */
    public function evidences(): HasMany
    {
        return $this->hasMany(EvidenceRecord::class, 'training_id')->orderBy('position')->orderBy('id');
    }

    /**
     * @return HasOne<TrainingResultRecord, $this>
     */
    public function result(): HasOne
    {
        return $this->hasOne(TrainingResultRecord::class, 'training_id');
    }

    public function hasCertification(): bool
    {
        return $this->certification !== Certification::None;
    }

    /**
     * Hasil peserta; seluruh jumlahnya kosong bila belum pernah disimpan. Memerlukan relasi result.
     */
    public function participantResult(): ParticipantResult
    {
        return $this->result?->toDomain() ?? ParticipantResult::empty();
    }

    /**
     * Dihitung dari SPF, silabus, dan bukti. Memerlukan relasi execution.letters.partner,
     * execution.evidences, dan evidences.
     */
    public function completeness(): Completeness
    {
        return Completeness::of(
            $this->execution->letters->mapWithKeys(fn (FacilitationLetterRecord $letter): array => [$letter->partner->name => $letter->status])->all(),
            $this->syllabus_url,
            $this->execution->evidences->concat($this->evidences)->map(fn (EvidenceRecord $evidence): Evidence => $evidence->toDomain())->all(),
            $this->status() === TrainingStatus::Finished,
        );
    }

    /**
     * Padanan SQL untuk Training::statusOn.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function havingStatus(Builder $query, TrainingStatus $status, CarbonImmutable $today): void
    {
        $day = $today->format('Y-m-d');
        $notStarted = fn (Builder $dates) => $dates->whereNull('starts_on')->orWhere('starts_on', '>', $day);
        $openWave = fn (Builder $waves) => $waves->where('opens_on', '<=', $day)->where('closes_on', '>=', $day);

        match ($status) {
            TrainingStatus::Cancelled => $query->whereNotNull('cancelled_at'),
            TrainingStatus::Upcoming => $query->whereNull('cancelled_at')->where($notStarted)->whereDoesntHave('waves', $openWave),
            TrainingStatus::Registration => $query->whereNull('cancelled_at')->where($notStarted)->whereHas('waves', $openWave),
            TrainingStatus::Ongoing => $query->whereNull('cancelled_at')->where('starts_on', '<=', $day)->where('ends_on', '>=', $day),
            TrainingStatus::Finished => $query->whereNull('cancelled_at')->where('ends_on', '<', $day),
        };
    }

    /**
     * Padanan SQL untuk ParticipantResult::isComplete.
     *
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function resultComplete(Builder $query, bool $complete = true): void
    {
        $query->{$complete ? 'whereHas' : 'whereDoesntHave'}('result', fn (Builder $result) => $result
            ->whereNotNull(['registered_total', 'accepted_total', 'onboarded_total', 'passed_total'])
            ->where(fn (Builder $certification) => $certification
                ->where('trainings.certification', Certification::None)
                ->orWhere(fn (Builder $counts) => $counts->whereNotNull(['certified', 'competent']))));
    }

    public function dates(): ?DateRange
    {
        return $this->starts_on === null || $this->ends_on === null ? null : new DateRange($this->starts_on, $this->ends_on);
    }

    public function status(): TrainingStatus
    {
        return Training::statusOn(CarbonImmutable::now(), $this->dates(), $this->cancelled_at !== null, $this->wavePeriods());
    }

    /**
     * Pendaftaran masih dibuka walau pelatihannya sudah berjalan.
     */
    public function isRegisteringWhileOngoing(): bool
    {
        return $this->status() === TrainingStatus::Ongoing && Training::isRegistrationOpen(CarbonImmutable::now(), $this->wavePeriods());
    }

    /**
     * Mis. "Gelombang 2 dibuka 15 Mei 2026", bila pendaftaran belum dibuka atau sedang jeda.
     */
    public function nextWaveNote(): ?string
    {
        $next = $this->status() === TrainingStatus::Upcoming ? Training::nextWave(CarbonImmutable::now(), $this->wavePeriods()) : null;

        $wave = $next === null ? null : $this->waves->get($next);

        return $wave === null ? null : sprintf(
            '%s dibuka %s',
            $this->waves->count() === 1 ? 'Pendaftaran' : 'Gelombang '.($next + 1),
            $wave->opens_on->translatedFormat('j F Y'),
        );
    }

    /**
     * @return array<int, DateRange>
     */
    private function wavePeriods(): array
    {
        return $this->waves->map(fn (RegistrationWaveRecord $wave): DateRange => $wave->period())->all();
    }

    /**
     * Nama yang dikenali pengguna, mis. "GTA · VD".
     */
    public function title(): string
    {
        return $this->academy->code.' · '.$this->theme;
    }
}
