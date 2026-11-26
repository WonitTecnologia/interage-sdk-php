<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationStarted é o resultado do início de conversa.
 */
final class ConversationStarted
{
    /**
     * @param string $protocol
     * @param ConversationDetail $conversation
     * @param MessageDetail $message
     */
    public function __construct(
        public readonly string $protocol,
        public readonly ConversationDetail $conversation,
        public readonly MessageDetail $message,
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
            conversation: ConversationDetail::fromArray(Data::object($data, 'conversation')),
            message: MessageDetail::fromArray(Data::object($data, 'message')),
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
        $out['conversation'] = $this->conversation->toArray();
        $out['message'] = $this->message->toArray();
        return $out;
    }
}
