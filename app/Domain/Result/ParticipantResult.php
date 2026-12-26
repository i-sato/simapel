<?php

declare(strict_types=1);

namespace App\Domain\Result;

use App\Domain\Shared\Percentage;

/**
 * Hasil peserta satu pelatihan, hanya berupa jumlah (B8). Boleh diisi bertahap.
 */
final readonly class ParticipantResult
{
    /**
     * @param  bool  $totalsOnly  Rincian L dan P tidak tersedia
     * @param  int|null  $certified  Peserta yang mengikuti sertifikasi; boleh melebihi yang lulus
     *
     * @throws InvalidResult
     */
    public function __construct(
        public bool $totalsOnly,
        public HeadCount $registered,
        public HeadCount $accepted,
        public HeadCount $onboarded,
        public HeadCount $passed,
        public ?int $certified = null,
        public ?int $competent = null,
    ) {
        $this->ensureStagesNarrow();

        foreach (['certified' => ['Sertifikasi', $certified], 'competent' => ['Kompeten', $competent]] as $field => [$label, $number]) {
            if ($number !== null) {
                HeadCount::checked($number, $label, $field);
            }
        }

        if ($competent !== null && $certified === null) {
            throw new InvalidResult('Isi jumlah peserta sertifikasi lebih dahulu.', 'certified');
        }

        if ($competent !== null && $competent > $certified) {
            throw new InvalidResult(sprintf('Jumlah kompeten tidak boleh melebihi peserta sertifikasi (%d).', $certified), 'competent');
        }
    }

    public static function empty(): self
    {
        return new self(false, HeadCount::empty(), HeadCount::empty(), HeadCount::empty(), HeadCount::empty());
    }

    public function count(ResultStage $stage): HeadCount
    {
        return match ($stage) {
            ResultStage::Registered => $this->registered,
            ResultStage::Accepted => $this->accepted,
            ResultStage::Onboarded => $this->onboarded,
            ResultStage::Passed => $this->passed,
        };
    }

    public function withoutCertification(): self
    {
        return new self($this->totalsOnly, $this->registered, $this->accepted, $this->onboarded, $this->passed);
    }

    /**
     * Seluruh jumlah sudah terisi, termasuk sertifikasi bila pelatihannya memilikinya.
     */
    public function isComplete(bool $hasCertification): bool
    {
        return array_all(ResultStage::cases(), fn (ResultStage $stage): bool => $this->count($stage)->isFilled())
            && (! $hasCertification || ($this->certified !== null && $this->competent !== null));
    }

    public function isEmpty(): bool
    {
        return ! array_any(ResultStage::cases(), fn (ResultStage $stage): bool => $this->count($stage)->isFilled())
            && $this->certified === null;
    }

    /**
     * Membedakan 0 dari belum diisi, tidak seperti operator ==.
     */
    public function isSameAs(self $other): bool
    {
        return $this->numbers() === $other->numbers();
    }

    public function notCompetent(): ?int
    {
        return $this->certified === null || $this->competent === null ? null : $this->certified - $this->competent;
    }

    public function hasMoreCertifiedThanPassed(): bool
    {
        return $this->certified !== null && $this->passed->total !== null && $this->certified > $this->passed->total;
    }

    public function passRate(): ?float
    {
        return Percentage::of($this->passed->total, $this->onboarded->total);
    }

    public function certificationRate(): ?float
    {
        return Percentage::of($this->certified, $this->passed->total);
    }

    public function competenceRate(): ?float
    {
        return Percentage::of($this->competent, $this->certified);
    }

    /**
     * @return list<bool|int|null>
     */
    private function numbers(): array
    {
        $numbers = [$this->totalsOnly, $this->certified, $this->competent];

        foreach (ResultStage::cases() as $stage) {
            $count = $this->count($stage);
            array_push($numbers, $count->male, $count->female, $count->total);
        }

        return $numbers;
    }

    /**
     * Tahapan yang belum diisi dilewati: pembandingnya tahapan terisi terdekat sebelumnya.
     */
    private function ensureStagesNarrow(): void
    {
        $previous = null;

        foreach (ResultStage::cases() as $stage) {
            $count = $this->count($stage);

            if (! $count->isFilled()) {
                continue;
            }

            if ($previous !== null) {
                $limit = $this->count($previous);

                foreach (['' => [$count->total, $limit->total], ' L' => [$count->male, $limit->male], ' P' => [$count->female, $limit->female]] as $suffix => [$number, $maximum]) {
                    if ($number !== null && $maximum !== null && $number > $maximum) {
                        throw new InvalidResult(sprintf(
                            'Jumlah %s%s tidak boleh melebihi %s%s (%d).',
                            mb_strtolower($stage->label()), $suffix, mb_strtolower($previous->label()), $suffix, $maximum,
                        ), $stage->value);
                    }
                }
            }

            $previous = $stage;
        }
    }
}
