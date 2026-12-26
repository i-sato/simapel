<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Tautan opsional ke dokumen di luar SIMAPEL. Hanya https yang diterima.
 */
final class SecureLink
{
    public const MAX_LENGTH = 500;

    /**
     * @return string|null Null bila isiannya kosong
     *
     * @throws InvalidExecution
     */
    public static function from(?string $value, string $field): ?string
    {
        $url = trim((string) $value);

        if ($url === '') {
            return null;
        }

        if (! str_starts_with(strtolower($url), 'https://') || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidExecution('Tautan harus diawali https://.', $field);
        }

        if (mb_strlen($url) > self::MAX_LENGTH) {
            throw new InvalidExecution(sprintf('Tautan maksimal %d karakter.', self::MAX_LENGTH), $field);
        }

        return $url;
    }
}
