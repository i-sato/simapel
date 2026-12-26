<?php

declare(strict_types=1);

namespace App\Domain\Execution;

use App\Domain\Shared\BusinessRuleViolation;

final class InvalidExecution extends BusinessRuleViolation
{
    /**
     * Memindahkan galat ke isian bersarang, mis. "theme" menjadi "trainings.0.theme".
     */
    public function under(string $prefix): self
    {
        return new self($this->getMessage(), $prefix.'.'.$this->field());
    }
}
