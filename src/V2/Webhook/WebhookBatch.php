<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Webhook;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * O corpo de cada POST do webhook: até 50 eventos.
 */
final class WebhookBatch
{
    /** @param list<WebhookEvent> $events */
    public function __construct(public readonly array $events)
    {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(Data::list($data, 'events', WebhookEvent::fromArray(...)));
    }
}
