<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageDetail é o detalhe da mensagem: os campos do histórico e os da entrega.
 */
final class MessageDetail
{
    /**
     * @param int $id id da mensagem, sempre dentro da conversa (GET /conversations/{protocol}/messages/{id}).
     * @param string $direction Valores: inbound, outbound.
     * @param string $sentBy Quem enviou: client (o contato), agent (atendente), bot (chatbot), ai_agent (agente de IA) ou agent_coex (resposta pelo app WhatsApp Business no celular). Valores: client, agent, bot, ai_agent, agent_coex.
     * @param string $type text, image, audio, video, file, sticker, template, interactive, location, contact, reaction (só quando a mensagem reagida foi apagada) ou unsupported.
     * @param string $status pending, sent, delivered, read ou failed.
     * @param bool $edited O remetente editou o conteúdo depois do envio.
     * @param list<MessageReaction> $reactions Reações à mensagem: a última de cada remetente, em ordem de chegada.
     * @param \DateTimeImmutable $createdAt
     * @param ConversationReference|null $agent O usuário, quando foi uma pessoa (GET /users).
     * @param string|null $content
     * @param string|null $caption
     * @param int|null $replyToId id da mensagem citada (a resposta a uma mensagem anterior). Pode apontar para uma mensagem apagada, que não está no histórico. null sem citação.
     * @param MessageMedia|null $media Mídia da mensagem; null sem mídia.
     * @param \DateTimeImmutable|null $removedAt O remetente apagou a mensagem para todos; o conteúdo original continua em content.
     * @param \DateTimeImmutable|null $sentAt
     * @param \DateTimeImmutable|null $deliveredAt
     * @param \DateTimeImmutable|null $readAt
     * @param \DateTimeImmutable|null $failedAt
     * @param MessageError|null $error Erro do envio, como o provedor devolveu; null sem erro.
     * @param string|null $providerId id da mensagem no provedor (o wamid no WhatsApp), para cruzar com os webhooks dele.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $direction,
        public readonly string $sentBy,
        public readonly string $type,
        public readonly string $status,
        public readonly bool $edited,
        public readonly array $reactions,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?ConversationReference $agent = null,
        public readonly ?string $content = null,
        public readonly ?string $caption = null,
        public readonly ?int $replyToId = null,
        public readonly ?MessageMedia $media = null,
        public readonly ?\DateTimeImmutable $removedAt = null,
        public readonly ?\DateTimeImmutable $sentAt = null,
        public readonly ?\DateTimeImmutable $deliveredAt = null,
        public readonly ?\DateTimeImmutable $readAt = null,
        public readonly ?\DateTimeImmutable $failedAt = null,
        public readonly ?MessageError $error = null,
        public readonly ?string $providerId = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::int($data, 'id'),
            direction: Data::string($data, 'direction'),
            sentBy: Data::string($data, 'sent_by'),
            type: Data::string($data, 'type'),
            status: Data::string($data, 'status'),
            edited: Data::bool($data, 'edited'),
            reactions: Data::list($data, 'reactions', MessageReaction::fromArray(...)),
            createdAt: Data::date($data, 'created_at'),
            agent: Data::nullableObject($data, 'agent', ConversationReference::fromArray(...)),
            content: Data::nullableString($data, 'content'),
            caption: Data::nullableString($data, 'caption'),
            replyToId: Data::nullableInt($data, 'reply_to_id'),
            media: Data::nullableObject($data, 'media', MessageMedia::fromArray(...)),
            removedAt: Data::nullableDate($data, 'removed_at'),
            sentAt: Data::nullableDate($data, 'sent_at'),
            deliveredAt: Data::nullableDate($data, 'delivered_at'),
            readAt: Data::nullableDate($data, 'read_at'),
            failedAt: Data::nullableDate($data, 'failed_at'),
            error: Data::nullableObject($data, 'error', MessageError::fromArray(...)),
            providerId: Data::nullableString($data, 'provider_id'),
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
        $out['direction'] = $this->direction;
        $out['sent_by'] = $this->sentBy;
        $out['agent'] = $this->agent === null ? null : $this->agent->toArray();
        $out['type'] = $this->type;
        $out['content'] = $this->content;
        $out['caption'] = $this->caption;
        $out['reply_to_id'] = $this->replyToId;
        $out['media'] = $this->media === null ? null : $this->media->toArray();
        $out['status'] = $this->status;
        $out['edited'] = $this->edited;
        $out['removed_at'] = $this->removedAt === null ? null : $this->removedAt->format(\DATE_RFC3339);
        $out['reactions'] = array_map(static fn (MessageReaction $i): array => $i->toArray(), $this->reactions);
        $out['created_at'] = $this->createdAt->format(\DATE_RFC3339);
        $out['sent_at'] = $this->sentAt === null ? null : $this->sentAt->format(\DATE_RFC3339);
        $out['delivered_at'] = $this->deliveredAt === null ? null : $this->deliveredAt->format(\DATE_RFC3339);
        $out['read_at'] = $this->readAt === null ? null : $this->readAt->format(\DATE_RFC3339);
        $out['failed_at'] = $this->failedAt === null ? null : $this->failedAt->format(\DATE_RFC3339);
        $out['error'] = $this->error === null ? null : $this->error->toArray();
        $out['provider_id'] = $this->providerId;
        return $out;
    }
}
