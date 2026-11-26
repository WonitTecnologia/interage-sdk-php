<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallRecordingDetail é o estado da gravação da ligação.
 */
final class CallRecordingDetail
{
    /**
     * @param bool $enabled a ligação foi gravada
     * @param bool $available dá para gerar o link agora (recording-link)
     * @param bool $archived removida pela retenção do armazenamento; não volta
     */
    public function __construct(
        public readonly bool $enabled,
        public readonly bool $available,
        public readonly bool $archived,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            enabled: Data::bool($data, 'enabled'),
            available: Data::bool($data, 'available'),
            archived: Data::bool($data, 'archived'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['enabled'] = $this->enabled;
        $out['available'] = $this->available;
        $out['archived'] = $this->archived;
        return $out;
    }
}
