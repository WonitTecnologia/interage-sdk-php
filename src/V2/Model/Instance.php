<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Instance é uma instância de canal na v2.
 */
final class Instance
{
    /**
     * @param string $id
     * @param string $name
     * @param string $source
     * @param string $channelType Valores: whatsapp, instagram, facebook, telegram.
     * @param bool $active
     * @param bool $receptive
     */
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $source,
        public readonly string $channelType,
        public readonly bool $active,
        public readonly bool $receptive,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data, 'id'),
            name: Data::string($data, 'name'),
            source: Data::string($data, 'source'),
            channelType: Data::string($data, 'channel_type'),
            active: Data::bool($data, 'active'),
            receptive: Data::bool($data, 'receptive'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['id'] = $this->id;
        $out['name'] = $this->name;
        $out['source'] = $this->source;
        $out['channel_type'] = $this->channelType;
        $out['active'] = $this->active;
        $out['receptive'] = $this->receptive;
        return $out;
    }
}
