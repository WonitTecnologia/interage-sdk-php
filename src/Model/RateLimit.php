<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Model;

use WonitTecnologia\Interage\Http\Response;

/**
 * Consumo da cota, lido dos headers X-RateLimit-Limit e X-RateLimit-Remaining.
 * A API não os envia em 401, 403, nos limites por IP nem quando a cota não pôde ser consultada.
 */
final class RateLimit
{
    /**
     * @param int $limit     Tamanho da cota da classe da rota (padrão ou ação).
     * @param int $remaining Requisições que ainda cabem agora.
     */
    public function __construct(
        public readonly int $limit,
        public readonly int $remaining,
    ) {
    }

    /** @internal */
    public static function fromResponse(Response $response): ?self
    {
        $limit = $response->header('X-RateLimit-Limit');
        $remaining = $response->header('X-RateLimit-Remaining');
        if ($limit === null || $remaining === null || !is_numeric($limit) || !is_numeric($remaining)) {
            return null;
        }
        return new self((int) $limit, (int) $remaining);
    }
}
