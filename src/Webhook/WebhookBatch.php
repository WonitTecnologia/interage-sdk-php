<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Corpo de cada entrega: um ou mais eventos (até 50), a processar na ordem do array.
 */
final class WebhookBatch
{
    /**
     * @param list<WebhookEvent> $events
     */
    public function __construct(public readonly array $events)
    {
    }

    /**
     * @internal
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(Data::list($data, 'events', static fn (array $i): WebhookEvent => WebhookEvent::fromArray($i)));
    }
}
