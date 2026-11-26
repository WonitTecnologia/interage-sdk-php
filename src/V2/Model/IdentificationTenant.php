<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * IdentificationTenant é o cliente dono do token, só pelo domínio (tenants.domain).
 */
final class IdentificationTenant
{
    /**
     * @param string $domain Endereço do cliente na plataforma (o host do base_url): serve para confirmar de qual cliente é o token.
     */
    public function __construct(
        public readonly string $domain,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            domain: Data::string($data, 'domain'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['domain'] = $this->domain;
        return $out;
    }
}
