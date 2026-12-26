<?php

declare(strict_types=1);

namespace App\Domain\Execution;

use App\Domain\Shared\DateRange;
use App\Domain\Shared\NameKey;
use App\Domain\Shared\WorkRegion;

/**
 * Pelaksanaan: satu periode di satu lokasi, berisi satu pelatihan atau lebih.
 *
 * Rencana yang sedang diajukan tidak dapat diubah. Setelah ditetapkan, pelatihan
 * tidak dihapus, melainkan dibatalkan, agar riwayatnya tetap ada.
 */
final readonly class Execution
{
    public const MAX_LOCATION = 150;

    public const MAX_NOTE = 1000;

    public string $location;

    public ?string $returnNote;

    /** @var list<int> Pegawai panitia balai */
    public array $committeeIds;

    public Logistics $logistics;

    /**
     * @param  array<int, Training>  $trainings  Kuncinya dipakai menunjuk isian yang salah
     * @param  list<FacilitationLetter>  $letters  Satu SPF untuk tiap mitra
     * @param  array<int, int>  $committeeIds
     * @param  Logistics  $logistics  Dikosongkan bila bukan luring
     *
     * @throws InvalidExecution
     */
    public function __construct(
        public ?int $id,
        public int $fiscalYearId,
        string $location,
        public DeliveryMode $mode,
        public array $trainings,
        public ?int $locationBatch = null,
        public ?WorkRegion $region = null,
        public ?DateRange $period = null,
        public PlanStatus $planStatus = PlanStatus::Draft,
        ?string $returnNote = null,
        public array $letters = [],
        array $committeeIds = [],
        Logistics $logistics = new Logistics,
    ) {
        $location = trim((string) preg_replace('/\s+/u', ' ', $location));

        if ($location === '' || mb_strlen($location) > self::MAX_LOCATION) {
            throw new InvalidExecution(sprintf('Lokasi wajib diisi, maksimal %d karakter.', self::MAX_LOCATION), 'location');
        }

        if ($locationBatch !== null && $locationBatch < 1) {
            throw new InvalidExecution('Isi dengan angka 1 atau lebih.', 'location_batch');
        }

        if ($trainings === []) {
            throw new InvalidExecution('Tambahkan sedikitnya satu pelatihan.', 'trainings');
        }

        $this->location = $location;
        $this->returnNote = $returnNote;
        $this->committeeIds = IdList::from($committeeIds);
        $this->logistics = $mode === DeliveryMode::Onsite ? $logistics : new Logistics;

        if (in_array($planStatus, [PlanStatus::Submitted, PlanStatus::Approved], true)) {
            $this->ensureComplete();
        }
    }

    public function isAt(string $location): bool
    {
        return NameKey::of($this->location) === NameKey::of($location);
    }

    /**
     * Isi yang sama, tanpa memperhatikan kunci daftar pelatihan.
     */
    public function hasSameContentAs(self $other): bool
    {
        return array_values($this->trainings) == array_values($other->trainings)
            && [$this->fiscalYearId, $this->location, $this->locationBatch, $this->region, $this->mode] === [$other->fiscalYearId, $other->location, $other->locationBatch, $other->region, $other->mode]
            && $this->period == $other->period
            && $this->letters == $other->letters
            && $this->committeeIds === $other->committeeIds
            && $this->logistics == $other->logistics;
    }

    public static function canEdit(PlanStatus $status): bool
    {
        return $status !== PlanStatus::Submitted;
    }

    /**
     * Hanya draf. Rencana yang pernah diajukan disimpan sebagai riwayat.
     */
    public static function canDelete(PlanStatus $status): bool
    {
        return $status === PlanStatus::Draft;
    }

    /**
     * @throws InvalidExecution
     */
    public function ensureDeletable(): void
    {
        if (! self::canDelete($this->planStatus)) {
            throw new InvalidExecution('Hanya rencana berstatus Draf yang dapat dihapus.', 'plan');
        }
    }

    public static function canSubmit(PlanStatus $status): bool
    {
        return $status === PlanStatus::Draft || $status === PlanStatus::Returned;
    }

    /**
     * Mengganti isi pelaksanaan. Status rencana, pembatalan pelatihan, dan SPF mitra
     * yang tetap dipilih dipertahankan.
     *
     * @param  array<int, Training>  $trainings
     * @param  array<int, int>  $partnerIds  Mitra penerima SPF
     * @param  array<int, int>  $committeeIds
     *
     * @throws InvalidExecution
     */
    public function revise(
        int $fiscalYearId,
        string $location,
        DeliveryMode $mode,
        array $trainings,
        ?int $locationBatch,
        ?WorkRegion $region,
        ?DateRange $period,
        array $partnerIds = [],
        array $committeeIds = [],
        Logistics $logistics = new Logistics,
    ): self {
        $this->ensureEditable();
        $trainings = $this->keepCancellation($trainings);

        return new self(
            $this->id, $fiscalYearId, $location, $mode, $trainings, $locationBatch, $region, $period, $this->planStatus,
            $this->returnNote, $this->lettersFor($partnerIds), $committeeIds, $logistics,
        );
    }

    /**
     * Menambahkan pelatihan baru tanpa mengubah waktu dan lokasi.
     *
     * @param  array<int, Training>  $trainings
     *
     * @throws InvalidExecution
     */
    public function addTrainings(array $trainings): self
    {
        $this->ensureEditable();

        if ($trainings === []) {
            throw new InvalidExecution('Tambahkan sedikitnya satu pelatihan.', 'trainings');
        }

        if ($this->planStatus === PlanStatus::Approved) {
            $this->ensureDated($trainings);
        }

        return $this->with(trainings: [...array_values($this->trainings), ...array_values($trainings)]);
    }

    /**
     * @throws InvalidExecution
     */
    public function submit(): self
    {
        if (! self::canSubmit($this->planStatus)) {
            throw new InvalidExecution('Hanya rencana berstatus Draf atau Dikembalikan yang dapat diajukan.', 'plan');
        }

        return new self(
            $this->id, $this->fiscalYearId, $this->location, $this->mode, $this->trainings,
            $this->locationBatch, $this->region, $this->period, PlanStatus::Submitted,
            letters: $this->letters, committeeIds: $this->committeeIds, logistics: $this->logistics,
        );
    }

    /**
     * @throws InvalidExecution
     */
    public function approve(): self
    {
        $this->ensureSubmitted();

        return $this->with(planStatus: PlanStatus::Approved);
    }

    /**
     * @throws InvalidExecution
     */
    public function returnForRevision(string $note): self
    {
        $this->ensureSubmitted();
        $note = trim($note);

        if ($note === '' || mb_strlen($note) > self::MAX_NOTE) {
            throw new InvalidExecution(sprintf('Catatan perbaikan wajib diisi, maksimal %d karakter.', self::MAX_NOTE), 'return_note');
        }

        return $this->with(planStatus: PlanStatus::Returned, returnNote: $note);
    }

    /**
     * @throws InvalidExecution
     */
    public function setTrainingCancelled(int $trainingId, bool $cancelled): self
    {
        if ($this->planStatus !== PlanStatus::Approved) {
            throw new InvalidExecution('Pelatihan hanya dapat dibatalkan setelah rencananya ditetapkan.', 'plan');
        }

        $found = $this->training($trainingId);
        $trainings = array_map(
            fn (Training $training): Training => $training->id === $found->id ? $training->withCancelled($cancelled) : $training,
            $this->trainings,
        );

        return $this->with(trainings: $trainings);
    }

    /**
     * Mengisi tautan satu pelatihan. Boleh pada status rencana apa pun, seperti SPF.
     *
     * @throws InvalidExecution
     */
    public function withTrainingLink(int $trainingId, TrainingLink $link, ?string $url): self
    {
        $updated = $this->training($trainingId)->withLink($link, $url);

        return $this->with(trainings: array_map(
            fn (Training $training): Training => $training->id === $trainingId ? $updated : $training,
            $this->trainings,
        ));
    }

    /**
     * @throws InvalidExecution bila bukan bagian dari pelaksanaan ini
     */
    public function training(int $trainingId): Training
    {
        foreach ($this->trainings as $training) {
            if ($training->id === $trainingId) {
                return $training;
            }
        }

        throw new InvalidExecution('Pelatihan tidak ditemukan pada pelaksanaan ini.', 'trainings');
    }

    /**
     * SPF awal untuk mitra yang baru dipilih.
     *
     * @param  array<int, int>  $partnerIds
     * @return list<FacilitationLetter>
     */
    public static function newLetters(array $partnerIds): array
    {
        return array_map(fn (int $partnerId): FacilitationLetter => new FacilitationLetter($partnerId), IdList::from($partnerIds));
    }

    /**
     * Memperbarui SPF satu mitra. Boleh dilakukan pada status rencana apa pun karena
     * suratnya sering dikerjakan sebelum rencana ditetapkan.
     *
     * @throws InvalidExecution bila mitranya bukan penerima SPF pelaksanaan ini
     */
    public function updateLetter(FacilitationLetter $letter): self
    {
        $this->letter($letter->partnerId);

        return $this->with(letters: array_map(
            fn (FacilitationLetter $current): FacilitationLetter => $current->partnerId === $letter->partnerId ? $letter : $current,
            $this->letters,
        ));
    }

    /**
     * @throws InvalidExecution
     */
    public function letter(int $partnerId): FacilitationLetter
    {
        return array_find($this->letters, fn (FacilitationLetter $letter): bool => $letter->partnerId === $partnerId)
            ?? throw new InvalidExecution('Mitra ini bukan penerima SPF pada pelaksanaan ini.', 'partner_ids');
    }

    /**
     * @param  array<int, int>  $partnerIds
     * @return list<FacilitationLetter>
     */
    private function lettersFor(array $partnerIds): array
    {
        $letters = self::newLetters($partnerIds);

        foreach ($this->letters as $current) {
            $index = array_find_key($letters, fn (FacilitationLetter $letter): bool => $letter->partnerId === $current->partnerId);

            if ($index !== null) {
                $letters[$index] = $current;
            } elseif ($current->isStarted()) {
                throw new InvalidExecution('Mitra yang SPF-nya sudah dikerjakan tidak dapat dilepas.', 'partner_ids');
            }
        }

        return $letters;
    }

    private function ensureEditable(): void
    {
        if (! self::canEdit($this->planStatus)) {
            throw new InvalidExecution('Rencana sedang diajukan. Tetapkan atau kembalikan dulu sebelum mengubahnya.', 'plan');
        }
    }

    private function ensureSubmitted(): void
    {
        if ($this->planStatus !== PlanStatus::Submitted) {
            throw new InvalidExecution('Rencana ini tidak sedang diajukan.', 'plan');
        }
    }

    /**
     * @param  array<int, Training>  $trainings
     * @return array<int, Training>
     */
    private function keepCancellation(array $trainings): array
    {
        $kept = [];

        foreach ($trainings as $key => $training) {
            if ($training->id !== null) {
                $current = $this->training($training->id);
                $kept[] = $training->id;
                $trainings[$key] = $training->withCancelled($current->isCancelled);
            }
        }

        if (count($kept) !== count(array_unique($kept))) {
            throw new InvalidExecution('Pelatihan yang sama terkirim lebih dari sekali.', 'trainings');
        }

        if ($this->planStatus === PlanStatus::Approved && count($kept) < count($this->trainings)) {
            throw new InvalidExecution('Pelatihan pada rencana yang sudah ditetapkan tidak dapat dihapus. Gunakan Batalkan pelatihan.', 'trainings');
        }

        return $trainings;
    }

    private function ensureComplete(): void
    {
        if ($this->region === null) {
            throw new InvalidExecution('Pilih wilayah sebelum mengajukan rencana.', 'region');
        }

        if ($this->period === null) {
            throw new InvalidExecution('Isi tanggal periode sebelum mengajukan rencana.', 'period_start');
        }

        $this->ensureDated($this->trainings);
    }

    /**
     * @param  array<int, Training>  $trainings
     */
    private function ensureDated(array $trainings): void
    {
        foreach ($trainings as $key => $training) {
            if ($training->dates === null && ! $training->isCancelled) {
                throw new InvalidExecution('Isi tanggal pelaksanaan pelatihan ini.', "trainings.{$key}.starts_on");
            }
        }
    }

    /**
     * @param  array<int, Training>|null  $trainings
     * @param  list<FacilitationLetter>|null  $letters
     */
    private function with(?array $trainings = null, ?PlanStatus $planStatus = null, ?string $returnNote = null, ?array $letters = null): self
    {
        return new self(
            $this->id, $this->fiscalYearId, $this->location, $this->mode, $trainings ?? $this->trainings,
            $this->locationBatch, $this->region, $this->period, $planStatus ?? $this->planStatus, $returnNote ?? $this->returnNote,
            $letters ?? $this->letters, $this->committeeIds, $this->logistics,
        );
    }
}
