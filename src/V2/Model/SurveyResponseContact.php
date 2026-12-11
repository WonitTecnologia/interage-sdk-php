<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseContact é quem recebeu a pesquisa.
 */
final class SurveyResponseContact
{
    /**
     * @param string $phone
     * @param string|null $id id do contato (GET /contacts/{id}); null quando a pesquisa não veio de uma conversa com contato cadastrado (ex.: pesquisa de voz).
     * @param string|null $name
     */
    public function __construct(
        public readonly string $phone,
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
            phone: Data::string($data, 'phone'),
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
        $out['phone'] = $this->phone;
        return $out;
    }
}
