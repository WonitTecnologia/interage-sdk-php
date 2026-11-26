<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignContact é o resultado do envio a um contato da campanha.
 */
final class CampaignContact
{
    /**
     * @param CampaignContactRef $contact
     * @param string $status pending (ainda não enviado), sent, delivered, read, replied, failed ou skipped (não enviado: ex. número repetido ou sem WhatsApp). Valores: pending, sent, delivered, read, replied, failed, skipped.
     * @param \DateTimeImmutable|null $sentAt
     * @param \DateTimeImmutable|null $deliveredAt
     * @param \DateTimeImmutable|null $readAt
     * @param \DateTimeImmutable|null $repliedAt
     * @param \DateTimeImmutable|null $failedAt
     * @param string|null $error Motivo da falha, como o provedor devolveu.
     * @param string|null $replyButton Botão do template que o contato tocou, quando respondeu por botão.
     * @param CampaignContactConversation|null $conversation Conversa aberta pela resposta do contato (GET /conversations/{protocol}). null sem resposta.
     */
    public function __construct(
        public readonly CampaignContactRef $contact,
        public readonly string $status,
        public readonly ?\DateTimeImmutable $sentAt = null,
        public readonly ?\DateTimeImmutable $deliveredAt = null,
        public readonly ?\DateTimeImmutable $readAt = null,
        public readonly ?\DateTimeImmutable $repliedAt = null,
        public readonly ?\DateTimeImmutable $failedAt = null,
        public readonly ?string $error = null,
        public readonly ?string $replyButton = null,
        public readonly ?CampaignContactConversation $conversation = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            contact: CampaignContactRef::fromArray(Data::object($data, 'contact')),
            status: Data::string($data, 'status'),
            sentAt: Data::nullableDate($data, 'sent_at'),
            deliveredAt: Data::nullableDate($data, 'delivered_at'),
            readAt: Data::nullableDate($data, 'read_at'),
            repliedAt: Data::nullableDate($data, 'replied_at'),
            failedAt: Data::nullableDate($data, 'failed_at'),
            error: Data::nullableString($data, 'error'),
            replyButton: Data::nullableString($data, 'reply_button'),
            conversation: Data::nullableObject($data, 'conversation', CampaignContactConversation::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['contact'] = $this->contact->toArray();
        $out['status'] = $this->status;
        $out['sent_at'] = $this->sentAt === null ? null : $this->sentAt->format(\DATE_RFC3339);
        $out['delivered_at'] = $this->deliveredAt === null ? null : $this->deliveredAt->format(\DATE_RFC3339);
        $out['read_at'] = $this->readAt === null ? null : $this->readAt->format(\DATE_RFC3339);
        $out['replied_at'] = $this->repliedAt === null ? null : $this->repliedAt->format(\DATE_RFC3339);
        $out['failed_at'] = $this->failedAt === null ? null : $this->failedAt->format(\DATE_RFC3339);
        $out['error'] = $this->error;
        $out['reply_button'] = $this->replyButton;
        $out['conversation'] = $this->conversation === null ? null : $this->conversation->toArray();
        return $out;
    }
}
