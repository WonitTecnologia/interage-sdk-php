<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Webhook;

use WonitTecnologia\Interage\V2\Internal\Data;
use WonitTecnologia\Interage\V2\Model\Call;
use WonitTecnologia\Interage\V2\Model\ConversationDetail;
use WonitTecnologia\Interage\V2\Model\RecordingLink;

/**
 * Um evento. id é único e se repete só em reentrega da mesma entrega: use-o para não processar
 * duas vezes. Cada tipo preenche os seus campos.
 */
final class WebhookEvent
{
    /**
     * @param ConversationDetail|null $conversation message.created e conversation.closed.
     * @param WebhookMessage|null     $message      message.created.
     * @param Call|null               $call         call.ended e call.recording_available.
     * @param RecordingLink|null      $recording    call.recording_available (link válido por 7 dias).
     * @param WebhookExtension|null   $extension    extension.status_changed.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?ConversationDetail $conversation = null,
        public readonly ?WebhookMessage $message = null,
        public readonly ?Call $call = null,
        public readonly ?RecordingLink $recording = null,
        public readonly ?WebhookExtension $extension = null,
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            type: Data::string($data, 'type'),
            createdAt: Data::date($data, 'created_at'),
            conversation: Data::nullableObject($data, 'conversation', ConversationDetail::fromArray(...)),
            message: Data::nullableObject($data, 'message', WebhookMessage::fromArray(...)),
            call: Data::nullableObject($data, 'call', Call::fromArray(...)),
            recording: Data::nullableObject($data, 'recording', RecordingLink::fromArray(...)),
            extension: Data::nullableObject($data, 'extension', WebhookExtension::fromArray(...)),
        );
    }
}
