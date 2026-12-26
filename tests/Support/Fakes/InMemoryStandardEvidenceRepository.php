<?php

namespace Tests\Support\Fakes;

use App\Application\Accountability\Contracts\StandardEvidenceRepository;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\EvidenceScope;
use App\Domain\Accountability\StandardEvidence;

final class InMemoryStandardEvidenceRepository implements StandardEvidenceRepository
{
    /** @var array<int, StandardEvidence> */
    public array $standards = [];

    public function find(int $id): ?StandardEvidence
    {
        return $this->standards[$id] ?? null;
    }

    public function all(): array
    {
        return array_values($this->standards);
    }

    public function insert(StandardEvidence $evidence, int $actorId): int
    {
        $id = count($this->standards) + 1;
        $this->standards[$id] = new StandardEvidence($id, $evidence->name, $evidence->kind, $evidence->scope, $evidence->onsite, $evidence->remote, $evidence->position);

        return $id;
    }

    public function update(StandardEvidence $evidence, int $actorId): void
    {
        $this->standards[(int) $evidence->id] = $evidence;
    }

    /**
     * ST Panitia, Bukti katering (hanya luring), dan BA Peserta.
     */
    public function seedBasics(): void
    {
        $required = EvidenceRequirement::Required;
        $this->insert(new StandardEvidence(null, 'ST Panitia', EvidenceKind::Assignment, EvidenceScope::Execution, $required, $required, 1), 0);
        $this->insert(new StandardEvidence(null, 'Bukti katering', EvidenceKind::Catering, EvidenceScope::Execution, $required, null, 2), 0);
        $this->insert(new StandardEvidence(null, 'BA Peserta', EvidenceKind::Minutes, EvidenceScope::Training, $required, $required, 3), 0);
    }
}
