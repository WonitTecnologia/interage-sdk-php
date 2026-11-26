<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Webhook;

use WonitTecnologia\Interage\V2\Internal\Data;
use WonitTecnologia\Interage\V2\Model\Extension;

/**
 * O ramal (o mesmo de extensions->get()) mais o status anterior.
 */
final class WebhookExtension
{
    public function __construct(
        public readonly Extension $extension,
        public readonly string $previousStatus,
    ) {
    }

    /** @param array<mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(Extension::fromArray($data), Data::string($data, 'previous_status'));
    }
}
