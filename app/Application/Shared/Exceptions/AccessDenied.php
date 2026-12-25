<?php

declare(strict_types=1);

namespace App\Application\Shared\Exceptions;

use RuntimeException;

/**
 * Pelaku tidak berhak menjalankan use case. Lapisan presentasi menampilkannya sebagai 403.
 */
final class AccessDenied extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Anda tidak berhak melakukan tindakan ini.');
    }
}
