<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseAgent é quem atendeu antes da pesquisa (nome do momento do atendimento).
 */
final class SurveyResponseAgent
{
    /**
     * @param string|null $id
     * @param string|null $name
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $name = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::nullableString($data, 'id'),
            name: Data::nullableString($data, 'name'),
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
        $out['name'] = $this->name;
        return $out;
    }
}
