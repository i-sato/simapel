<?php

declare(strict_types=1);

namespace App\Application\Accountability;

use App\Application\Accountability\Contracts\EvidenceRepository;
use App\Application\Accountability\Contracts\StandardEvidenceRepository;
use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceScope;
use App\Domain\Accountability\StandardEvidence;
use App\Domain\Execution\Execution;

/**
 * Menyalin daftar bukti standar ke pelaksanaan dan pelatihan baru. Dipanggil di dalam
 * transaksi penyimpanan pelaksanaan.
 */
final readonly class CopyStandardEvidence
{
    public function __construct(
        private StandardEvidenceRepository $standards,
        private EvidenceRepository $evidences,
    ) {}

    /**
     * Bila mode berubah, bukti standar disesuaikan dengan mode baru. Bukti yang sudah
     * diisi atau ditandai tidak berlaku dipertahankan.
     *
     * @param  Execution  $saved  Pelaksanaan tersimpan, lengkap dengan id pelatihannya
     * @param  Execution|null  $before  Null untuk pelaksanaan baru
     */
    public function handle(Execution $saved, ?Execution $before, int $actorId): void
    {
        $standards = $this->standards->all();
        $trainingIds = array_map(intval(...), array_column($saved->trainings, 'id'));
        $isModeChanged = $before !== null && $before->mode !== $saved->mode;
        $existing = [];

        if ($isModeChanged) {
            $existing = $this->removeUnused($saved, $standards);
        } elseif ($before !== null) {
            $trainingIds = array_values(array_diff($trainingIds, array_column($before->trainings, 'id')));
        }

        foreach ($standards as $standard) {
            $targets = match (true) {
                $standard->scope === EvidenceScope::Training => $trainingIds,
                $before === null || $isModeChanged => [null],
                default => [],
            };

            foreach ($targets as $trainingId) {
                $copy = $standard->copyFor($saved->mode, (int) $saved->id, $trainingId);
                $isPresent = array_any($existing, fn (Evidence $evidence): bool => $evidence->standardId === $standard->id && $evidence->trainingId === $trainingId);

                if ($copy !== null && ! $isPresent) {
                    $this->evidences->insert($copy, $actorId);
                }
            }
        }
    }

    /**
     * @param  list<StandardEvidence>  $standards
     * @return list<Evidence> Bukti yang dipertahankan
     */
    private function removeUnused(Execution $saved, array $standards): array
    {
        $kept = [];

        foreach ($this->evidences->ofExecution((int) $saved->id) as $evidence) {
            $standard = array_find($standards, fn (StandardEvidence $standard): bool => $standard->id === $evidence->standardId);

            if ($standard !== null && $evidence->isBlank() && $standard->requirementFor($saved->mode) === null) {
                $this->evidences->delete((int) $evidence->id);
            } else {
                $kept[] = $evidence;
            }
        }

        return $kept;
    }
}
