<?php

declare(strict_types=1);

namespace App\Domain\Result;

use App\Domain\Shared\Percentage;

/**
 * Gabungan hasil beberapa pelatihan. Persentasenya dihitung dari jumlah seluruh peserta,
 * bukan rata-rata tiap pelatihan.
 */
final readonly class ResultTotals
{
    /**
     * @param  array<int, ParticipantResult>  $results  Hasil yang seluruh tahapannya sudah terisi
     */
    public function __construct(private array $results) {}

    public function isEmpty(): bool
    {
        return $this->results === [];
    }

    /**
     * @return int|null Null bila belum ada hasil
     */
    public function count(ResultStage $stage): ?int
    {
        return $this->isEmpty() ? null : array_sum(array_map(fn (ParticipantResult $result): int => (int) $result->count($stage)->total, $this->results));
    }

    /**
     * Rincian L dan P. Hanya tersedia bila semua hasil memilikinya, agar jumlahnya sama dengan total.
     *
     * @return array{int, int}|null
     */
    public function genders(ResultStage $stage): ?array
    {
        $counts = array_map(fn (ParticipantResult $result): HeadCount => $result->count($stage), $this->results);

        if ($counts === [] || array_any($counts, fn (HeadCount $count): bool => $count->male === null || $count->female === null)) {
            return null;
        }

        return [(int) array_sum(array_column($counts, 'male')), (int) array_sum(array_column($counts, 'female'))];
    }

    public function passRate(): ?float
    {
        return Percentage::of($this->count(ResultStage::Passed), $this->count(ResultStage::Onboarded));
    }
}
