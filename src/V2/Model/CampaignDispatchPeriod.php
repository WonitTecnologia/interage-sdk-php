<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignDispatchPeriod é um período de disparo.
 */
final class CampaignDispatchPeriod
{
    /**
     * @param string $start
     * @param string $end
     */
    public function __construct(
        public readonly string $start,
        public readonly string $end,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            start: Data::string($data, 'start'),
            end: Data::string($data, 'end'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['start'] = $this->start;
        $out['end'] = $this->end;
        return $out;
    }
}
