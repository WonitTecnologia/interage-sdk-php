<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * CampaignRejectedContact é um contato que a importação não incluiu.
 */
final class CampaignRejectedContact
{
    /**
     * @param int $index Índice do contato em contacts (a partir de 0). Em campanhas de grupos, a posição na lista dos grupos (a partir de 1).
     * @param string $reason
     * @param string|null $phone
     */
    public function __construct(
        public readonly int $index,
        public readonly string $reason,
        public readonly ?string $phone = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            index: Data::int($data, 'index'),
            reason: Data::string($data, 'reason'),
            phone: Data::nullableString($data, 'phone'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['index'] = $this->index;
        if (!Data::empty($this->phone)) {
            $out['phone'] = $this->phone;
        }
        $out['reason'] = $this->reason;
        return $out;
    }
}
