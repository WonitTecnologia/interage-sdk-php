<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Internal;

use WonitTecnologia\Interage\Exception\UnexpectedResponseException;
use WonitTecnologia\Interage\Http\Response;

/**
 * Resposta 2xx já decodificada.
 *
 * @internal Não faz parte da API pública do SDK.
 */
final class HttpResult
{
    /**
     * @param array<mixed>|null $data
     */
    public function __construct(
        public readonly Response $response,
        public readonly bool $replayed,
        public readonly ?array $data,
    ) {
    }

    /**
     * O `data` do envelope. Sem ele, a resposta está fora do contrato — numa ação
     * (envio, ligação, campanha) ela pode ter sido executada mesmo assim.
     *
     * @return array<mixed>
     */
    public function requireData(): array
    {
        if ($this->data === null) {
            throw new UnexpectedResponseException(sprintf(
                'interage: resposta inesperada da API (HTTP %d): sem o campo data — a ação pode ter sido executada',
                $this->response->statusCode,
            ), $this->response->statusCode);
        }
        return $this->data;
    }
}
