<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionPickupGroupRequest é um grupo de captura pedido no corpo (pelo número do grupo na
 * tela).
 */
final class ExtensionPickupGroupRequest
{
    /**
     * @param int $number
     * @param bool|null $canCall
     * @param bool|null $canPickup
     */
    public function __construct(
        public readonly int $number = 0,
        public readonly ?bool $canCall = null,
        public readonly ?bool $canPickup = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            number: Data::int($data, 'number'),
            canCall: Data::nullableBool($data, 'can_call'),
            canPickup: Data::nullableBool($data, 'can_pickup'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['number'] = $this->number;
        if (!Data::empty($this->canCall)) {
            $out['can_call'] = $this->canCall;
        }
        if (!Data::empty($this->canPickup)) {
            $out['can_pickup'] = $this->canPickup;
        }
        return $out;
    }
}
