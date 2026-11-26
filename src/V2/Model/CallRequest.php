<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallRequest é o corpo do click to call (os mesmos campos valem na query string).
 */
final class CallRequest
{
    /**
     * @param string $extension
     * @param string $destination
     */
    public function __construct(
        public readonly string $extension = '',
        public readonly string $destination = '',
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            extension: Data::string($data, 'extension'),
            destination: Data::string($data, 'destination'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['extension'] = $this->extension;
        $out['destination'] = $this->destination;
        return $out;
    }
}
