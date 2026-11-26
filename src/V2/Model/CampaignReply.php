<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignReply é como a resposta do contato é contada.
 */
final class CampaignReply
{
    /**
     * @param bool $withoutContext true: a mensagem do contato sem citar o template também conta como resposta, dentro de window_hours.
     * @param int $windowHours
     */
    public function __construct(
        public readonly bool $withoutContext,
        public readonly int $windowHours,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            withoutContext: Data::bool($data, 'without_context'),
            windowHours: Data::int($data, 'window_hours'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['without_context'] = $this->withoutContext;
        $out['window_hours'] = $this->windowHours;
        return $out;
    }
}
