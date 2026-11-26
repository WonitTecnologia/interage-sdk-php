<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Internal\Data;
use WonitTecnologia\Interage\Model\ConversationSummary;

/**
 * Evento entregue ao seu endpoint. Só os campos do tipo vêm preenchidos.
 */
final class WebhookEvent
{
    /** Mensagem nova na conversa ($conversation + $message). Chega em ordem. */
    public const MESSAGE_CREATED = 'message.created';
    /** Conversa encerrada ($conversation). Chega em ordem. */
    public const CONVERSATION_CLOSED = 'conversation.closed';
    /** Ligação encerrada ($call). Pode chegar fora de ordem: use $createdAt. */
    public const CALL_ENDED = 'call.ended';
    /** Gravação disponível ($call + $recording). Pode chegar fora de ordem. */
    public const CALL_RECORDING_AVAILABLE = 'call.recording_available';
    /** Ramal mudou de status ($extension). Chega em ordem. */
    public const EXTENSION_STATUS_CHANGED = 'extension.status_changed';
    /** Botão Testar do painel: só id, tipo e data. */
    public const PING = 'ping';

    /**
     * @param string $id Único por evento e o mesmo num reenvio raro: use para deduplicar.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly \DateTimeImmutable $createdAt,
        public readonly ?ConversationSummary $conversation,
        public readonly ?WebhookMessage $message,
        public readonly ?WebhookCall $call,
        public readonly ?WebhookRecording $recording,
        public readonly ?WebhookExtension $extension,
    ) {
    }

    /**
     * @internal
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $obj = static fn (string $key): ?array => isset($data[$key]) && is_array($data[$key]) ? $data[$key] : null;
        $conversation = $obj('conversation');
        $message = $obj('message');
        $call = $obj('call');
        $recording = $obj('recording');
        $extension = $obj('extension');
        return new self(
            Data::string($data, 'id'),
            Data::string($data, 'type'),
            Data::date($data, 'created_at'),
            $conversation === null ? null : ConversationSummary::fromArray($conversation),
            $message === null ? null : WebhookMessage::fromArray($message),
            $call === null ? null : WebhookCall::fromArray($call),
            $recording === null ? null : WebhookRecording::fromArray($recording),
            $extension === null ? null : WebhookExtension::fromArray($extension),
        );
    }
}
