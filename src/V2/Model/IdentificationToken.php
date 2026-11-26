<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * IdentificationToken identifica o token sem o valor: prefix é o mesmo prefixo da tela de
 * tokens.
 */
final class IdentificationToken
{
    /**
     * @param string $name
     * @param string $prefix
     * @param \DateTimeImmutable $expiresAt no fuso do cliente
     */
    public function __construct(
        public readonly string $name,
        public readonly string $prefix,
        public readonly \DateTimeImmutable $expiresAt,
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
            prefix: Data::string($data, 'prefix'),
            expiresAt: Data::date($data, 'expires_at'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['name'] = $this->name;
        $out['prefix'] = $this->prefix;
        $out['expires_at'] = $this->expiresAt->format(\DATE_RFC3339);
        return $out;
    }
}
