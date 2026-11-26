<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Conversation é uma conversa na lista da v2.
 */
final class Conversation
{
    /**
     * @param string $protocol
     * @param string $status Valores: bot, ai_agent, queue, attending, coex, finished.
     * @param string $channelType
     * @param ConversationContact $contact
     * @param \DateTimeImmutable $createdAt
     * @param string|null $channelAddress Endereço do canal da empresa por onde a conversa passou: o número do WhatsApp, o id da página ou do perfil. Vem mesmo com o canal excluído.
     * @param string|null $instanceId id da instância ativa com esse endereço (GET /instances). null no webchat e quando o canal foi excluído e não recadastrado; com o número recadastrado, é o id da instância nova.
     * @param string|null $direction Valores: inbound, outbound.
     * @param ConversationReference|null $queue Fila da conversa (id de GET /queues). null quando não passou por fila.
     * @param ConversationReference|null $agent Atendente da conversa (id de GET /users). null quando não foi atendida por pessoa.
     * @param \DateTimeImmutable|null $lastMessageAt
     * @param \DateTimeImmutable|null $queuedAt
     * @param \DateTimeImmutable|null $assignedAt
     * @param \DateTimeImmutable|null $finishedAt
     */
    public function __construct(
        public readonly string $protocol,
        public readonly string $status,
        public readonly string $channelType,
        public readonly ConversationContact $contact,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?string $channelAddress = null,
        public readonly ?string $instanceId = null,
        public readonly ?string $direction = null,
        public readonly ?ConversationReference $queue = null,
        public readonly ?ConversationReference $agent = null,
        public readonly ?\DateTimeImmutable $lastMessageAt = null,
        public readonly ?\DateTimeImmutable $queuedAt = null,
        public readonly ?\DateTimeImmutable $assignedAt = null,
        public readonly ?\DateTimeImmutable $finishedAt = null,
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
            status: Data::string($data, 'status'),
            channelType: Data::string($data, 'channel_type'),
            contact: ConversationContact::fromArray(Data::object($data, 'contact')),
            createdAt: Data::date($data, 'created_at'),
            channelAddress: Data::nullableString($data, 'channel_address'),
            instanceId: Data::nullableString($data, 'instance_id'),
            direction: Data::nullableString($data, 'direction'),
            queue: Data::nullableObject($data, 'queue', ConversationReference::fromArray(...)),
            agent: Data::nullableObject($data, 'agent', ConversationReference::fromArray(...)),
            lastMessageAt: Data::nullableDate($data, 'last_message_at'),
            queuedAt: Data::nullableDate($data, 'queued_at'),
            assignedAt: Data::nullableDate($data, 'assigned_at'),
            finishedAt: Data::nullableDate($data, 'finished_at'),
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
        $out['status'] = $this->status;
        $out['channel_type'] = $this->channelType;
        $out['channel_address'] = $this->channelAddress;
        $out['instance_id'] = $this->instanceId;
        $out['direction'] = $this->direction;
        $out['contact'] = $this->contact->toArray();
        $out['queue'] = $this->queue === null ? null : $this->queue->toArray();
        $out['agent'] = $this->agent === null ? null : $this->agent->toArray();
        $out['last_message_at'] = $this->lastMessageAt === null ? null : $this->lastMessageAt->format(\DATE_RFC3339);
        $out['created_at'] = $this->createdAt->format(\DATE_RFC3339);
        $out['queued_at'] = $this->queuedAt === null ? null : $this->queuedAt->format(\DATE_RFC3339);
        $out['assigned_at'] = $this->assignedAt === null ? null : $this->assignedAt->format(\DATE_RFC3339);
        $out['finished_at'] = $this->finishedAt === null ? null : $this->finishedAt->format(\DATE_RFC3339);
        return $out;
    }
}
