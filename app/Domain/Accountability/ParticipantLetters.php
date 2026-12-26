<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

/**
 * Urutan BA, SK, lalu ST Peserta pada satu pelatihan. Urutannya hanya diingatkan, tidak dikunci (B15).
 */
final class ParticipantLetters
{
    private const ORDER = [EvidenceKind::Minutes, EvidenceKind::Decree, EvidenceKind::Assignment];

    /**
     * Bukti pertama dari tiap jenis, menurut urutan tampil.
     *
     * @param  array<int, Evidence>  $evidences
     * @return array<int, Evidence> Kuncinya nomor langkah, mulai dari 1
     */
    public static function steps(array $evidences): array
    {
        $steps = [];

        foreach (self::ORDER as $index => $kind) {
            $evidence = array_find($evidences, fn (Evidence $evidence): bool => $evidence->trainingId !== null && $evidence->kind === $kind);

            if ($evidence !== null) {
                $steps[$index + 1] = $evidence;
            }
        }

        return $steps;
    }

    /**
     * @param  array<int, Evidence>  $evidences
     * @return string|null Mis. "SK Peserta sudah ada, BA Peserta belum ada."
     */
    public static function notice(array $evidences): ?string
    {
        $steps = self::steps($evidences);
        $filled = array_filter($steps, fn (Evidence $evidence): bool => $evidence->status() === EvidenceStatus::Available);

        if ($filled === []) {
            return null;
        }

        $last = max(array_keys($filled));
        $missing = array_filter($steps, fn (Evidence $evidence, int $step): bool => $step < $last && $evidence->status() === EvidenceStatus::Missing, ARRAY_FILTER_USE_BOTH);

        return $missing === [] ? null : sprintf('%s sudah ada, %s belum ada.', $filled[$last]->name, implode(' dan ', array_column($missing, 'name')));
    }
}
