<?php

declare(strict_types=1);

namespace App\Domain\FiscalYear;

use DateTimeImmutable;

/**
 * Tahun anggaran. Tahun baru selalu berstatus Persiapan sampai diaktifkan (B20, B37).
 */
final readonly class FiscalYear
{
    public const MIN_YEAR = 2020;

    public const MAX_YEAR = 2100;

    /** Batas tutup buku (B22), sekaligus hari pertama tahun berikutnya disiapkan otomatis (B20). */
    private const CLOSING_MONTH_DAY = '12-15';

    /** Hari pertama peringatan bukti yang belum lengkap (B25). */
    private const CLOSING_REMINDER_MONTH_DAY = '12-01';

    /**
     * @param  int  $onboardingThreshold  Persen modul minimal agar peserta dihitung onboarding (B6)
     *
     * @throws InvalidFiscalYear
     */
    public function __construct(
        public ?int $id,
        public int $year,
        public int $onboardingThreshold,
        public FiscalYearStatus $status = FiscalYearStatus::Preparation,
        public bool $createdAutomatically = false,
        public ?int $academiesCopiedFrom = null,
    ) {
        if ($year < self::MIN_YEAR || $year > self::MAX_YEAR) {
            throw new InvalidFiscalYear(sprintf('Tahun harus antara %d dan %d.', self::MIN_YEAR, self::MAX_YEAR), 'year');
        }

        if ($onboardingThreshold < 1 || $onboardingThreshold > 100) {
            throw new InvalidFiscalYear('Batas onboarding harus antara 1 dan 100 persen.', 'onboarding_threshold');
        }
    }

    public static function labelFor(int $year): string
    {
        return 'TA '.$year;
    }

    public static function closingDateOf(int $year): DateTimeImmutable
    {
        return new DateTimeImmutable($year.'-'.self::CLOSING_MONTH_DAY);
    }

    /**
     * Peringatan tetap berlaku setelah batas tutup buku lewat, sampai buktinya lengkap.
     */
    public static function isClosingReminderDue(int $year, DateTimeImmutable $today): bool
    {
        return $today->format('Y-m-d') >= $year.'-'.self::CLOSING_REMINDER_MONTH_DAY;
    }

    /**
     * Mulai 15 Desember, tahun anggaran berikutnya boleh disiapkan otomatis.
     */
    public static function nextYearIsDue(DateTimeImmutable $today): bool
    {
        return $today->format('m-d') >= self::CLOSING_MONTH_DAY;
    }

    public function label(): string
    {
        return self::labelFor($this->year);
    }

    public function isActive(): bool
    {
        return $this->status === FiscalYearStatus::Active;
    }

    public function activate(): self
    {
        return $this->with(status: FiscalYearStatus::Active);
    }

    public function withOnboardingThreshold(int $percent): self
    {
        return $this->with(onboardingThreshold: $percent);
    }

    private function with(?int $onboardingThreshold = null, ?FiscalYearStatus $status = null): self
    {
        return new self(
            $this->id,
            $this->year,
            $onboardingThreshold ?? $this->onboardingThreshold,
            $status ?? $this->status,
            $this->createdAutomatically,
            $this->academiesCopiedFrom,
        );
    }
}
