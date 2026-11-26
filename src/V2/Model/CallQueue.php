<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CallQueue é a fila por onde a ligação passou.
 */
final class CallQueue
{
    /**
     * @param string $name nome de exibição
     * @param int|null $waitSeconds
     */
    public function __construct(
        public readonly string $name,
        public readonly ?int $waitSeconds = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::string($data, 'name'),
            waitSeconds: Data::nullableInt($data, 'wait_seconds'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['name'] = $this->name;
        $out['wait_seconds'] = $this->waitSeconds;
        return $out;
    }
}
