<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageTemplateSent é o resultado: onde o template ficou e a mensagem.
 */
final class MessageTemplateSent
{
    /**
     * @param string $protocol Protocolo da conversa do envio: a conversa ativa do contato, se havia uma, ou a conversa criada para o envio (encerrada até o contato responder). Use para acompanhar o status: GET /conversations/{protocol}/messages/{id}.
     * @param MessageDetail $message
     */
    public function __construct(
        public readonly string $protocol,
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
        $out['message'] = $this->message->toArray();
        return $out;
    }
}
