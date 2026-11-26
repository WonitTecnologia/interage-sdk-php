<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageReaction é uma reação a uma mensagem.
 */
final class MessageReaction
{
    /**
     * @param string $emoji
     * @param string $sentBy
     */
    public function __construct(
        public readonly string $emoji,
        public readonly string $sentBy,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emoji: Data::string($data, 'emoji'),
            sentBy: Data::string($data, 'sent_by'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['emoji'] = $this->emoji;
        $out['sent_by'] = $this->sentBy;
        return $out;
    }
}
