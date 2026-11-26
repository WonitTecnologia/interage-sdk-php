<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Identification é a resposta de GET /api/public/v2. Nunca leva o token nem o hash.
 */
final class Identification
{
    /**
     * @param string $name
     * @param string $version
     * @param string $documentation
     * @param IdentificationTenant $tenant
     * @param IdentificationToken $token
     * @param list<string> $modules
     * @param IdentificationRateLimit $rateLimit
     * @param list<IdentificationPermission> $permissions
     */
    public function __construct(
        public readonly string $name,
        public readonly string $version,
        public readonly string $documentation,
        public readonly IdentificationTenant $tenant,
        public readonly IdentificationToken $token,
        public readonly array $modules,
        public readonly IdentificationRateLimit $rateLimit,
        public readonly array $permissions,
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
            version: Data::string($data, 'version'),
            documentation: Data::string($data, 'documentation'),
            tenant: IdentificationTenant::fromArray(Data::object($data, 'tenant')),
            token: IdentificationToken::fromArray(Data::object($data, 'token')),
            modules: Data::list($data, 'modules'),
            rateLimit: IdentificationRateLimit::fromArray(Data::object($data, 'rate_limit')),
            permissions: Data::list($data, 'permissions', IdentificationPermission::fromArray(...)),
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
        $out['version'] = $this->version;
        $out['documentation'] = $this->documentation;
        $out['tenant'] = $this->tenant->toArray();
        $out['token'] = $this->token->toArray();
        $out['modules'] = $this->modules;
        $out['rate_limit'] = $this->rateLimit->toArray();
        $out['permissions'] = array_map(static fn (IdentificationPermission $i): array => $i->toArray(), $this->permissions);
        return $out;
    }
}
