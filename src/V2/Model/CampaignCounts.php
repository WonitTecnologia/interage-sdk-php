<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignCounts são os contadores da campanha.
 */
final class CampaignCounts
{
    /**
     * @param int $total
     * @param int $sent
     * @param int $delivered
     * @param int $read
     * @param int $replied
     * @param int $failed
     */
    public function __construct(
        public readonly int $total,
        public readonly int $sent,
        public readonly int $delivered,
        public readonly int $read,
        public readonly int $replied,
        public readonly int $failed,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            total: Data::int($data, 'total'),
            sent: Data::int($data, 'sent'),
            delivered: Data::int($data, 'delivered'),
            read: Data::int($data, 'read'),
            replied: Data::int($data, 'replied'),
            failed: Data::int($data, 'failed'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['total'] = $this->total;
        $out['sent'] = $this->sent;
        $out['delivered'] = $this->delivered;
        $out['read'] = $this->read;
        $out['replied'] = $this->replied;
        $out['failed'] = $this->failed;
        return $out;
    }
}
