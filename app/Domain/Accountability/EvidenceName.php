<?php

declare(strict_types=1);

namespace App\Domain\Accountability;

/**
 * Merapikan nama bukti, yang boleh ditulis bebas.
 */
final class EvidenceName
{
    public const MAX_LENGTH = 150;

    /**
     * @throws InvalidEvidence
     */
    public static function from(string $name): string
    {
        $name = trim((string) preg_replace('/\s+/u', ' ', $name));

        if ($name === '' || mb_strlen($name) > self::MAX_LENGTH) {
            throw new InvalidEvidence(sprintf('Nama bukti wajib diisi, maksimal %d karakter.', self::MAX_LENGTH), 'name');
        }

        return $name;
    }
}
