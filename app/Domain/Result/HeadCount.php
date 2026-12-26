<?php

declare(strict_types=1);

namespace App\Domain\Result;

/**
 * Jumlah peserta satu tahapan. Null berarti belum diisi, berbeda dari 0.
 */
final readonly class HeadCount
{
    public const MAX = 1_000_000;

    private function __construct(public ?int $male, public ?int $female, public ?int $total) {}

    public static function empty(): self
    {
        return new self(null, null, null);
    }

    /**
     * Rincian L dan P; totalnya dihitung.
     *
     * @throws InvalidResult
     */
    public static function split(?int $male, ?int $female, ResultStage $stage): self
    {
        if ($male === null && $female === null) {
            return self::empty();
        }

        if ($male === null || $female === null) {
            throw new InvalidResult(sprintf('%s: isi jumlah L dan P. Isi 0 bila tidak ada.', $stage->label()), $stage->value);
        }

        return new self(self::checked($male, $stage->label(), $stage->value), self::checked($female, $stage->label(), $stage->value), $male + $female);
    }

    /**
     * Total saja, untuk rekap tanpa rincian L dan P.
     *
     * @throws InvalidResult
     */
    public static function totalOnly(?int $total, ResultStage $stage): self
    {
        return $total === null ? self::empty() : new self(null, null, self::checked($total, $stage->label(), $stage->value));
    }

    /**
     * @throws InvalidResult
     */
    public static function checked(int $number, string $label, string $field): int
    {
        if ($number < 0 || $number > self::MAX) {
            throw new InvalidResult(sprintf('%s: isi dengan angka 0 sampai %s.', $label, number_format(self::MAX, 0, ',', '.')), $field);
        }

        return $number;
    }

    public function isFilled(): bool
    {
        return $this->total !== null;
    }
}
