<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * RecordingLink é o link temporário da gravação.
 */
final class RecordingLink
{
    /**
     * @param string $url
     * @param \DateTimeImmutable $expiresAt no fuso do cliente
     */
    public function __construct(
        public readonly string $url,
        public readonly \DateTimeImmutable $expiresAt,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            url: Data::string($data, 'url'),
            expiresAt: Data::date($data, 'expires_at'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['url'] = $this->url;
        $out['expires_at'] = $this->expiresAt->format(\DATE_RFC3339);
        return $out;
    }
}
