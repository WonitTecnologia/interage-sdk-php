<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionSessionTimers são os session timers (segundos).
 */
final class ExtensionSessionTimers
{
    /**
     * @param int|null $expires
     * @param int|null $minSe
     */
    public function __construct(
        public readonly ?int $expires = null,
        public readonly ?int $minSe = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: Data::nullableInt($data, 'expires'),
            minSe: Data::nullableInt($data, 'min_se'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['expires'] = $this->expires;
        $out['min_se'] = $this->minSe;
        return $out;
    }
}
