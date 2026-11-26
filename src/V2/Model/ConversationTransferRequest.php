<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationTransferRequest é o corpo do transfer: queue_id, user_id ou os dois.
 */
final class ConversationTransferRequest
{
    /**
     * @param string|null $queueId Fila de chat de destino (GET /queues). Sozinha, a conversa vai para a fila; com user_id, troca a fila e atribui ao usuário.
     * @param string|null $userId Usuário de destino (GET /users). Sem queue_id, a conversa fica na fila atual.
     */
    public function __construct(
        public readonly ?string $queueId = null,
        public readonly ?string $userId = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            queueId: Data::nullableString($data, 'queue_id'),
            userId: Data::nullableString($data, 'user_id'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['queue_id'] = $this->queueId;
        $out['user_id'] = $this->userId;
        return $out;
    }
}
