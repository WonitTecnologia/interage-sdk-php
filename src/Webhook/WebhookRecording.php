<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Webhook;

use WonitTecnologia\Interage\Internal\Data;

/**
 * Gravação do call.recording_available — o mesmo link de Telephony::createRecordingTempLink(), já gerado.
 */
final class WebhookRecording
{
    public function __construct(
        public readonly string $url,
        public readonly ?\DateTimeImmutable $expiresAt,
    ) {
    }

    /**
     * @internal
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(Data::string($data, 'url'), Data::nullableDate($data, 'expires_at'));
    }
}
