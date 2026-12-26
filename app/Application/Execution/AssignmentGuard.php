<?php

declare(strict_types=1);

namespace App\Application\Execution;

use App\Application\Identity\Contracts\UserAccountRepository;
use App\Application\Partner\Contracts\PartnerRepository;
use App\Domain\Execution\InvalidExecution;

/**
 * Memastikan pegawai dan mitra yang dipilih benar-benar terdaftar.
 */
final readonly class AssignmentGuard
{
    public function __construct(
        private UserAccountRepository $accounts,
        private PartnerRepository $partners,
    ) {}

    /**
     * @param  array<int, int>  $assigned  Pegawai yang sudah bertugas boleh dipertahankan walau kini nonaktif
     *
     * @throws InvalidExecution
     */
    public function ensureEmployee(int $employeeId, array $assigned, string $field): void
    {
        $account = $this->accounts->find($employeeId) ?? throw new InvalidExecution('Pegawai tidak ditemukan.', $field);

        if (! $account->isActive && ! in_array($employeeId, $assigned, true)) {
            throw new InvalidExecution('Pegawai yang dipilih sudah nonaktif.', $field);
        }
    }

    /**
     * @throws InvalidExecution
     */
    public function ensurePartner(int $partnerId, string $field): void
    {
        if ($this->partners->find($partnerId) === null) {
            throw new InvalidExecution('Mitra tidak ditemukan.', $field);
        }
    }
}
