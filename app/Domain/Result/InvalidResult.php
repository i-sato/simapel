<?php

declare(strict_types=1);

namespace App\Domain\Result;

use App\Domain\Shared\BusinessRuleViolation;

final class InvalidResult extends BusinessRuleViolation {}
