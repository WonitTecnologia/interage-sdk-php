<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ConversationStartRequest é o corpo do POST /conversations.
 */
final class ConversationStartRequest
{
    /**
     * @param ConversationStartRequestTemplate $template
     * @param string $instanceId id da instância de WhatsApp (GET /instances).
     * @param string $to Número de destino, com DDI.
     * @param string $contactName Nome do contato, usado se o número ainda não tem contato cadastrado.
     * @param string $userId Usuário que fica com a conversa (GET /users), ativo e com acesso ao canal.
     * @param string $queueId Fila de chat da conversa (GET /queues), opcional.
     */
    public function __construct(
        public readonly ConversationStartRequestTemplate $template,
        public readonly string $instanceId = '',
        public readonly string $to = '',
        public readonly string $contactName = '',
        public readonly string $userId = '',
        public readonly string $queueId = '',
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            template: ConversationStartRequestTemplate::fromArray(Data::object($data, 'template')),
            instanceId: Data::string($data, 'instance_id'),
            to: Data::string($data, 'to'),
            contactName: Data::string($data, 'contact_name'),
            userId: Data::string($data, 'user_id'),
            queueId: Data::string($data, 'queue_id'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['instance_id'] = $this->instanceId;
        $out['to'] = $this->to;
        $out['contact_name'] = $this->contactName;
        $out['user_id'] = $this->userId;
        $out['queue_id'] = $this->queueId;
        $out['template'] = $this->template->toArray();
        return $out;
    }
}
