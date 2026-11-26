<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionCapabilities liberados no ramal. dnd, forward_internal e forward_external são os
 * mesmos que os PUT de dnd e forwarding conferem (PSEndpoint.PermiteDnd / PermiteDesvioInterno /
 * Externo).
 */
final class ExtensionCapabilities
{
    /**
     * @param bool $dnd pode ligar o Não perturbe
     * @param bool $forwardInternal pode desviar para ramal do cliente
     * @param bool $forwardExternal pode desviar para número externo
     * @param bool|null $spyMonitor pode monitorar (espionar) outros ramais
     * @param bool|null $spyMonitored pode ser monitorado
     * @param bool|null $subscribe aceita SUBSCRIBE (BLF/presença)
     */
    public function __construct(
        public readonly bool $dnd,
        public readonly bool $forwardInternal,
        public readonly bool $forwardExternal,
        public readonly ?bool $spyMonitor = null,
        public readonly ?bool $spyMonitored = null,
        public readonly ?bool $subscribe = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            dnd: Data::bool($data, 'dnd'),
            forwardInternal: Data::bool($data, 'forward_internal'),
            forwardExternal: Data::bool($data, 'forward_external'),
            spyMonitor: Data::nullableBool($data, 'spy_monitor'),
            spyMonitored: Data::nullableBool($data, 'spy_monitored'),
            subscribe: Data::nullableBool($data, 'subscribe'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['dnd'] = $this->dnd;
        $out['forward_internal'] = $this->forwardInternal;
        $out['forward_external'] = $this->forwardExternal;
        $out['spy_monitor'] = $this->spyMonitor;
        $out['spy_monitored'] = $this->spyMonitored;
        $out['subscribe'] = $this->subscribe;
        return $out;
    }
}
