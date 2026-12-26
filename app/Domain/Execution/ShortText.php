<?php

declare(strict_types=1);

namespace App\Domain\Execution;

/**
 * Merapikan teks satu baris: spasi ganda digabung dan panjangnya dibatasi.
 */
final class ShortText
{
    public const MAX_LENGTH = 150;

    /**
     * @return string|null Null bila isiannya kosong
     *
     * @throws InvalidExecution
     */
    public static function from(?string $value, string $label, string $field): ?string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', (string) $value));

        if (mb_strlen($text) > self::MAX_LENGTH) {
            throw new InvalidExecution(sprintf('%s maksimal %d karakter.', $label, self::MAX_LENGTH), $field);
        }

        return $text === '' ? null : $text;
    }
}
