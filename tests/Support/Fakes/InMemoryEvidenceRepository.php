<?php

namespace Tests\Support\Fakes;

use App\Application\Accountability\Contracts\EvidenceRepository;
use App\Domain\Accountability\Evidence;

final class InMemoryEvidenceRepository implements EvidenceRepository
{
    /** @var array<int, Evidence> */
    public array $evidences = [];

    private int $nextId = 1;

    public function find(int $id): ?Evidence
    {
        return $this->evidences[$id] ?? null;
    }

    public function ofExecution(int $executionId): array
    {
        return array_values(array_filter($this->evidences, fn (Evidence $evidence): bool => $evidence->executionId === $executionId));
    }

    public function insert(Evidence $evidence, int $actorId): int
    {
        $id = $this->nextId++;
        $this->evidences[$id] = new Evidence(
            $id, $evidence->executionId, $evidence->trainingId, $evidence->kind, $evidence->name, $evidence->requirement, $evidence->position,
            $evidence->url, $evidence->documentDate, $evidence->waiverReason, $evidence->standardId,
        );

        return $id;
    }

    public function update(Evidence $evidence, int $actorId): void
    {
        $this->evidences[(int) $evidence->id] = $evidence;
    }

    public function delete(int $id): void
    {
        unset($this->evidences[$id]);
    }

    /**
     * Mis. ["Bukti katering", "101 BA Peserta"]; angkanya id pelatihan.
     *
     * @return list<string>
     */
    public function names(int $executionId): array
    {
        return array_map(fn (Evidence $evidence): string => trim($evidence->trainingId.' '.$evidence->name), $this->ofExecution($executionId));
    }

    public function named(string $name): Evidence
    {
        return array_find($this->evidences, fn (Evidence $evidence): bool => $evidence->name === $name) ?? throw new \LogicException("{$name} tidak ada.");
    }
}
