<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignCreateRequestTemplate é o template da campanha.
 */
final class CampaignCreateRequestTemplate
{
    /**
     * @param string $id id do template (GET /templates), aprovado, da instância.
     * @param list<string>|null $params Valores das variáveis, iguais para todos os contatos. Sem eles, valem os variables de cada contato ou, sem esses, os dados do contato pelo mapeamento do template.
     */
    public function __construct(
        public readonly string $id = '',
        public readonly ?array $params = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            params: Data::list($data, 'params'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['id'] = $this->id;
        $out['params'] = $this->params;
        return $out;
    }
}
