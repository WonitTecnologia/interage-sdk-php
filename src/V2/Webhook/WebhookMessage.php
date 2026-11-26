<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Webhook;

use WonitTecnologia\Interage\V2\Internal\Data;
use WonitTecnologia\Interage\V2\Model\ConversationReference;

/**
 * A mensagem da v2 sem status e sem reações (cada reação é um message.created de type
 * reaction), com o link da mídia já gerado.
 */
final class WebhookMessage
{
    /** @param string $sentBy client, agent, bot, ai_agent ou agent_coex. */
    public function __construct(
        public readonly int $id,
        public readonly string $direction,
        public readonly string $sentBy,
        public readonly string $type,
        public readonly bool $edited,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?ConversationReference $agent = null,
        public readonly ?string $content = null,
        public readonly ?string $caption = null,
        public readonly ?int $replyToId = null,
        public readonly ?WebhookMessageMedia $media = null,
        public readonly ?\DateTimeImmutable $removedAt = null,
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::int($data, 'id'),
            direction: Data::string($data, 'direction'),
            sentBy: Data::string($data, 'sent_by'),
            type: Data::string($data, 'type'),
            edited: Data::bool($data, 'edited'),
            createdAt: Data::date($data, 'created_at'),
            agent: Data::nullableObject($data, 'agent', ConversationReference::fromArray(...)),
            content: Data::nullableString($data, 'content'),
            caption: Data::nullableString($data, 'caption'),
            replyToId: Data::nullableInt($data, 'reply_to_id'),
            media: Data::nullableObject($data, 'media', WebhookMessageMedia::fromArray(...)),
            removedAt: Data::nullableDate($data, 'removed_at'),
        );
    }
}
