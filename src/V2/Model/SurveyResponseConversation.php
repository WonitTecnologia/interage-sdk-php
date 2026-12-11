<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * SurveyResponseConversation é a conversa em que a pesquisa foi enviada.
 */
final class SurveyResponseConversation
{
    /**
     * @param string $protocol
     */
    public function __construct(
        public readonly string $protocol,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            protocol: Data::string($data, 'protocol'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['protocol'] = $this->protocol;
        return $out;
    }
}
