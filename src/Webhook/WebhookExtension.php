<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Foto do ramal no extension.status_changed. $status e $previousStatus seguem a prioridade
 * offline, in_call, dnd, online.
 */
final class WebhookExtension
{
    public function __construct(
        public readonly string $number,
        public readonly string $name,
        public readonly string $status,
        public readonly string $previousStatus,
        public readonly bool $registered,
        public readonly bool $inCall,
        public readonly bool $dnd,
        public readonly ?string $forwardAlways,
        public readonly ?string $forwardNoAnswer,
        public readonly ?string $forwardBusy,
    ) {
    }

    /**
     * @internal
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            Data::string($data, 'number'),
            Data::string($data, 'name'),
            Data::string($data, 'status'),
            Data::string($data, 'previous_status'),
            Data::bool($data, 'registered'),
            Data::bool($data, 'in_call'),
            Data::bool($data, 'dnd'),
            Data::nullableString($data, 'forward_always'),
            Data::nullableString($data, 'forward_no_answer'),
            Data::nullableString($data, 'forward_busy'),
        );
    }
}
