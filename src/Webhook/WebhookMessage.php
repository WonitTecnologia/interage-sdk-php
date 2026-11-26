<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Mensagem do message.created: a do histórico, sem status e sem media_url, mais o link pronto da mídia.
 */
final class WebhookMessage
{
    /**
     * @param string  $sentBy           client | bot | ai_agent | agent | agent_coex.
     * @param ?string $mediaLink        Link temporário para baixar a mídia (vale até $mediaLinkExpiresAt).
     * @param bool    $mediaUnavailable A mensagem tem mídia, mas sem link disponível.
     * @param ?int    $replyToId        Mensagem citada; numa reação, a mensagem que recebeu a reação.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $direction,
        public readonly string $sentBy,
        public readonly string $messageType,
        public readonly ?string $content,
        public readonly ?string $caption,
        public readonly ?string $mediaMime,
        public readonly ?string $mediaFileName,
        public readonly ?string $mediaLink,
        public readonly ?\DateTimeImmutable $mediaLinkExpiresAt,
        public readonly bool $mediaUnavailable,
        public readonly ?int $replyToId,
        public readonly \DateTimeImmutable $createdAt,
    ) {
    }

    /**
     * @internal
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Data::int($data, 'id'),
            Data::string($data, 'direction'),
            Data::string($data, 'sent_by'),
            Data::string($data, 'message_type'),
            Data::nullableString($data, 'content'),
            Data::nullableString($data, 'caption'),
            Data::nullableString($data, 'media_mime'),
            Data::nullableString($data, 'media_file_name'),
            Data::nullableString($data, 'media_link'),
            Data::nullableDate($data, 'media_link_expires_at'),
            Data::bool($data, 'media_unavailable'),
            Data::nullableInt($data, 'reply_to_id'),
            Data::date($data, 'created_at'),
        );
    }
}
