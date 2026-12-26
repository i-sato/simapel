<?php

declare(strict_types=1);

namespace App\Domain\FiscalYear;

/**
 * Akademi pada satu tahun anggaran. Susunannya dapat berganti tiap tahun (B9).
 */
final readonly class Academy
{
    public const MAX_CODE = 20;

    public const MAX_NAME = 150;

    public const MAX_CRITERION = 100;

    public string $code;

    public ?string $name;

    /** Syarat peserta dihitung onboarding, hanya sebagai keterangan pengisian (B68). */
    public ?string $onboardingCriterion;

    /**
     * @throws InvalidAcademy
     */
    public function __construct(
        public ?int $id,
        public int $fiscalYearId,
        string $code,
        ?string $name = null,
        public bool $isActive = true,
        ?string $onboardingCriterion = null,
    ) {
        $code = trim($code);
        $name = trim((string) $name);
        $onboardingCriterion = trim((string) $onboardingCriterion);

        if ($code === '' || mb_strlen($code) > self::MAX_CODE) {
            throw new InvalidAcademy(sprintf('Singkatan wajib diisi, maksimal %d karakter.', self::MAX_CODE), 'code');
        }

        if (mb_strlen($name) > self::MAX_NAME) {
            throw new InvalidAcademy(sprintf('Nama lengkap maksimal %d karakter.', self::MAX_NAME), 'name');
        }

        if (mb_strlen($onboardingCriterion) > self::MAX_CRITERION) {
            throw new InvalidAcademy(sprintf('Kriteria onboarding maksimal %d karakter.', self::MAX_CRITERION), 'onboarding_criterion');
        }

        $this->code = $code;
        $this->name = $name === '' ? null : $name;
        $this->onboardingCriterion = $onboardingCriterion === '' ? null : $onboardingCriterion;
    }

    public function hasCode(string $code): bool
    {
        return mb_strtolower($this->code) === mb_strtolower(trim($code));
    }

    public function describe(string $code, ?string $name, ?string $onboardingCriterion): self
    {
        return new self($this->id, $this->fiscalYearId, $code, $name, $this->isActive, $onboardingCriterion);
    }

    public function withActive(bool $active): self
    {
        return new self($this->id, $this->fiscalYearId, $this->code, $this->name, $active, $this->onboardingCriterion);
    }

    public function copyTo(int $fiscalYearId): self
    {
        return new self(null, $fiscalYearId, $this->code, $this->name, onboardingCriterion: $this->onboardingCriterion);
    }
}
