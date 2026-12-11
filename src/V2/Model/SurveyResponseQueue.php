<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseQueue é a fila de chat do atendimento.
 */
final class SurveyResponseQueue
{
    /**
     * @param string|null $id id da fila (GET /queues); null quando a fila foi excluída.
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
