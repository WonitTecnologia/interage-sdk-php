<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage;

use WonitTecnologia\Interage\Model\RateLimit;

/**
 * Dados de cada resposta HTTP, entregues ao callback Options::$onResponse.
 */
final class ResponseInfo
{
    /**
     * @param ?RateLimit $rateLimit           Headers X-RateLimit-*; null quando a API não os enviou.
     * @param bool       $idempotencyReplayed true quando a API devolveu a resposta guardada de uma
     *                                        requisição anterior com a mesma Idempotency-Key.
     */
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly int $statusCode,
        public readonly ?RateLimit $rateLimit,
        public readonly bool $idempotencyReplayed,
    ) {
    }
}
