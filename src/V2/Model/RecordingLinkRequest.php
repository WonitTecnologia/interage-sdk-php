<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * RecordingLinkRequest é o corpo opcional do recording-link.
 */
final class RecordingLinkRequest
{
    /**
     * @param int|null $expiresIn
     */
    public function __construct(
        public readonly ?int $expiresIn = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            expiresIn: Data::nullableInt($data, 'expires_in'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['expires_in'] = $this->expiresIn;
        return $out;
    }
}
