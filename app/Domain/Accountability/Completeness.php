<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

use App\Domain\Execution\LetterStatus;

/**
 * Kelengkapan satu pelatihan: jumlah yang sudah ada dan nama yang kurang.
 */
final readonly class Completeness
{
    /**
     * @param  list<string>  $missing  Nama bukti yang belum ada, menurut urutan tampil
     */
    private function __construct(public int $total, public array $missing) {}

    /**
     * SPF dihitung per mitra dan baru lengkap setelah terkirim. Tanpa mitra,
     * atau bila ditandai tidak diperlukan, SPF tidak dihitung.
     *
     * @param  array<string, LetterStatus>  $letters  Nama mitra => status SPF
     * @param  array<int, Evidence>  $evidences  Bukti pelaksanaan, lalu bukti pelatihan
     */
    public static function of(array $letters, ?string $syllabusUrl, array $evidences, bool $trainingFinished): self
    {
        $common = array_filter($evidences, fn (Evidence $evidence): bool => $evidence->trainingId === null);
        $own = array_filter($evidences, fn (Evidence $evidence): bool => $evidence->trainingId !== null);
        $items = [];

        foreach ($letters as $partner => $status) {
            if ($status !== LetterStatus::NotRequired) {
                $items[] = [count($letters) === 1 ? 'SPF' : "SPF {$partner}", ! $status->isPending()];
            }
        }

        $items = [...$items, ...self::counted($common, $trainingFinished), ['Silabus', $syllabusUrl !== null], ...self::counted($own, $trainingFinished)];

        return new self(count($items), array_column(array_filter($items, fn (array $item): bool => ! $item[1]), 0));
    }

    public function done(): int
    {
        return $this->total - count($this->missing);
    }

    public function isComplete(): bool
    {
        return $this->missing === [];
    }

    public function label(): string
    {
        return sprintf('%d dari %d lengkap', $this->done(), $this->total);
    }

    /**
     * @param  array<int, Evidence>  $evidences
     * @return list<array{string, bool}>
     */
    private static function counted(array $evidences, bool $trainingFinished): array
    {
        return array_values(array_map(
            fn (Evidence $evidence): array => [$evidence->name, $evidence->status() === EvidenceStatus::Available],
            array_filter($evidences, fn (Evidence $evidence): bool => $evidence->isCounted($trainingFinished)),
        ));
    }
}
