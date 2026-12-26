<?php

declare(strict_types=1);

namespace App\Application\Shared;

use App\Application\Identity\Contracts\UserAccountRepository;
use App\Application\Shared\Exceptions\AccessDenied;

/**
 * Memastikan pelaku adalah Super Admin aktif, terlepas dari pemeriksaan di rute.
 */
final readonly class SuperAdminGuard
{
    public function __construct(private UserAccountRepository $users) {}

    /**
     * @throws AccessDenied
     */
    public function ensure(int $actorId): void
    {
        $actor = $this->users->find($actorId);

        if ($actor === null || ! $actor->isActive || ! $actor->role->isSuperAdmin()) {
            throw new AccessDenied;
        }
    }
}
