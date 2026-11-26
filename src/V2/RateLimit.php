<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

/**
 * Os headers X-RateLimit-* da resposta.
 */
final class RateLimit
{
    /**
     * @param int    $reset Segundos até o limite voltar.
     * @param string $scope tenant (cota do cliente) ou ip.
     */
    public function __construct(
        public readonly int $limit,
        public readonly int $remaining,
        public readonly int $reset,
        public readonly string $scope,
    ) {
    }
}
