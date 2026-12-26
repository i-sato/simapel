<?php

declare(strict_types=1);

namespace App\Domain\Performance;

use App\Domain\Shared\NameKey;
use App\Domain\Shared\Percentage;
use DateTimeImmutable;

/**
 * Indikator Perjanjian Kinerja (PK) pada satu tahun anggaran. Target dan realisasinya
 * diisi manual (B10, B13); hanya capaiannya yang dihitung.
 */
final readonly class PerformanceIndicator
{
    public const MAX_NAME = 300;

    public const MAX_PEOPLE = 10_000_000;

    public string $name;

    /**
     * @param  int|null  $academyId  Null berarti seluruh akademi
     * @param  DateTimeImmutable|null  $dataDate  Tanggal posisi realisasi
     *
     * @throws InvalidIndicator
     */
    public function __construct(
        public ?int $id,
        public int $fiscalYearId,
        public ?int $academyId,
        string $name,
        public IndicatorUnit $unit,
        public ?float $target = null,
        public ?float $realization = null,
        public ?DateTimeImmutable $dataDate = null,
    ) {
        $name = trim((string) preg_replace('/\s+/u', ' ', $name));

        if ($name === '' || mb_strlen($name) > self::MAX_NAME) {
            throw new InvalidIndicator(sprintf('Nama indikator wajib diisi, maksimal %d karakter.', self::MAX_NAME), 'name');
        }

        $this->ensureFitsUnit($target, 'target');
        $this->ensureFitsUnit($realization, 'realization');

        if ($realization !== null && $dataDate === null) {
            throw new InvalidIndicator('Isi tanggal data untuk realisasi ini.', 'data_date');
        }

        $this->name = $name;
    }

    /**
     * @return float|null Capaian dalam persen; null selama target atau realisasinya belum dapat dihitung
     */
    public function achievement(): ?float
    {
        return Percentage::of($this->realization, $this->target);
    }

    public function isDuplicateOf(self $other): bool
    {
        return $this->id !== $other->id
            && $this->fiscalYearId === $other->fiscalYearId
            && $this->academyId === $other->academyId
            && NameKey::of($this->name) === NameKey::of($other->name);
    }

    /**
     * Membedakan 0 dari belum diisi, tidak seperti operator ==.
     */
    public function hasSameContentAs(self $other): bool
    {
        return $this->content() === $other->content();
    }

    /**
     * @return list<string|int|float|null>
     */
    private function content(): array
    {
        return [$this->academyId, $this->name, $this->unit->value, $this->target, $this->realization, $this->dataDate?->format('Y-m-d')];
    }

    private function ensureFitsUnit(?float $number, string $field): void
    {
        if ($number === null) {
            return;
        }

        if ($this->unit === IndicatorUnit::Percent && ($number < 0 || $number > 100)) {
            throw new InvalidIndicator('Persentase diisi dengan angka 0 sampai 100.', $field);
        }

        if ($this->unit === IndicatorUnit::People && ($number < 0 || $number > self::MAX_PEOPLE || floor($number) !== $number)) {
            throw new InvalidIndicator('Jumlah orang diisi dengan bilangan bulat, 0 atau lebih.', $field);
        }
    }
}
