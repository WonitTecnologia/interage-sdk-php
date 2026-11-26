<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationLastMessage é a última mensagem da conversa.
 */
final class ConversationLastMessage
{
    /**
     * @param string|null $content
     * @param string|null $type
     * @param string|null $direction
     */
    public function __construct(
        public readonly ?string $content = null,
        public readonly ?string $type = null,
        public readonly ?string $direction = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            content: Data::nullableString($data, 'content'),
            type: Data::nullableString($data, 'type'),
            direction: Data::nullableString($data, 'direction'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['content'] = $this->content;
        $out['type'] = $this->type;
        $out['direction'] = $this->direction;
        return $out;
    }
}
