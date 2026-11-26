<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageSendRequestLocation é a localização enviada.
 */
final class MessageSendRequestLocation
{
    /**
     * @param float|null $latitude
     * @param float|null $longitude
     * @param string $name
     * @param string $address
     */
    public function __construct(
        public readonly ?float $latitude = null,
        public readonly ?float $longitude = null,
        public readonly string $name = '',
        public readonly string $address = '',
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            latitude: Data::nullableFloat($data, 'latitude'),
            longitude: Data::nullableFloat($data, 'longitude'),
            name: Data::string($data, 'name'),
            address: Data::string($data, 'address'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['latitude'] = $this->latitude;
        $out['longitude'] = $this->longitude;
        $out['name'] = $this->name;
        $out['address'] = $this->address;
        return $out;
    }
}
