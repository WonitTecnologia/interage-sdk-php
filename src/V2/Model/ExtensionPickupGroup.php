<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionPickupGroup é um grupo de captura em que o ramal está.
 */
final class ExtensionPickupGroup
{
    /**
     * @param string $name
     * @param bool $canCall as ligações dele podem ser capturadas pelo grupo
     * @param bool $canPickup captura as ligações do grupo
     * @param int|null $number número do grupo na tela de grupos de captura
     */
    public function __construct(
        public readonly string $name,
        public readonly bool $canCall,
        public readonly bool $canPickup,
        public readonly ?int $number = null,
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
            canCall: Data::bool($data, 'can_call'),
            canPickup: Data::bool($data, 'can_pickup'),
            number: Data::nullableInt($data, 'number'),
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
        $out['name'] = $this->name;
        $out['can_call'] = $this->canCall;
        $out['can_pickup'] = $this->canPickup;
        return $out;
    }
}
