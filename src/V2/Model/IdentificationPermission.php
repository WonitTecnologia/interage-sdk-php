<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * IdentificationPermission é uma rota da v2 liberada no token e as ações liberadas nela.
 */
final class IdentificationPermission
{
    /**
     * @param string $route
     * @param list<string> $actions
     */
    public function __construct(
        public readonly string $route,
        public readonly array $actions,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            route: Data::string($data, 'route'),
            actions: Data::list($data, 'actions'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['route'] = $this->route;
        $out['actions'] = $this->actions;
        return $out;
    }
}
