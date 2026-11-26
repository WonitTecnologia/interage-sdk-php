<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Queue é uma fila de atendimento (chat ou voz) na v2.
 */
final class Queue
{
    /**
     * @param string $id
     * @param string $channel Valores: chat, voice.
     * @param string $name
     * @param string $strategy Estratégia de distribuição. Chat: ringall, roundrobin, random, linear, leastchats. Voz: ringall, leastrecent, fewestcalls, random, rrmemory, rrordered, linear, wrandom.
     * @param bool $active A fila de voz não tem desativação: é sempre true.
     * @param string|null $number Número da fila de voz (o que se disca ou se usa na URA). null na fila de chat.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $channel,
        public readonly string $name,
        public readonly string $strategy,
        public readonly bool $active,
        public readonly ?string $number = null,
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
            channel: Data::string($data, 'channel'),
            name: Data::string($data, 'name'),
            strategy: Data::string($data, 'strategy'),
            active: Data::bool($data, 'active'),
            number: Data::nullableString($data, 'number'),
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
        $out['channel'] = $this->channel;
        $out['name'] = $this->name;
        $out['number'] = $this->number;
        $out['strategy'] = $this->strategy;
        $out['active'] = $this->active;
        return $out;
    }
}
