<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Model;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Retorno do envio de template HSM.
 */
final class SendTemplateResult
{
    /**
     * @param ?int $internalMessageId ID interno da mensagem — use em Messages::getMessageStatus(). Só vem no envio
     *                                com atendimento ($assignedUserId); sem ele, é null.
     * @param bool $replayed          true quando a resposta é a guardada de um envio anterior com a mesma
     *                                Idempotency-Key — nada foi enviado de novo.
     */
    public function __construct(
        public readonly string $messageId,
        public readonly ?int $internalMessageId,
        public readonly ?int $conversationId,
        public readonly ?string $protocol,
        public readonly bool $replayed = false,
    ) {
    }

    /**
     * @internal Usado pelo SDK para montar o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data, bool $replayed = false): self
    {
        return new self(
            Data::string($data, 'message_id'),
            Data::nullableInt($data, 'internal_message_id'),
            Data::nullableInt($data, 'conversation_id'),
            Data::nullableString($data, 'protocol'),
            $replayed,
        );
    }
}
