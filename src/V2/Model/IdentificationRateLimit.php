<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * IdentificationRateLimit é a cota em vigor para o cliente: uma só para todas as rotas da v2
 * (somando todos os tokens dele e a cota padrão da v1), recomposta continuamente ao longo da
 * janela.
 */
final class IdentificationRateLimit
{
    /**
     * @param int $limit tamanho da cota (requisições)
     * @param int $windowSeconds tempo para a cota se recompor inteira
     */
    public function __construct(
        public readonly int $limit,
        public readonly int $windowSeconds,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            limit: Data::int($data, 'limit'),
            windowSeconds: Data::int($data, 'window_seconds'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['limit'] = $this->limit;
        $out['window_seconds'] = $this->windowSeconds;
        return $out;
    }
}
