<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * PedidoRecursos: capabilities do PATCH/POST.
 */
final class ExtensionCapabilitiesUpdate
{
    /**
     * @param bool|null|Absent $dnd
     * @param bool|null|Absent $forwardInternal
     * @param bool|null|Absent $forwardExternal
     * @param bool|null|Absent $spyMonitor
     * @param bool|null|Absent $spyMonitored
     * @param bool|null|Absent $subscribe
     */
    public function __construct(
        public readonly bool|Absent|null $dnd = Absent::Field,
        public readonly bool|Absent|null $forwardInternal = Absent::Field,
        public readonly bool|Absent|null $forwardExternal = Absent::Field,
        public readonly bool|Absent|null $spyMonitor = Absent::Field,
        public readonly bool|Absent|null $spyMonitored = Absent::Field,
        public readonly bool|Absent|null $subscribe = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            dnd: array_key_exists('dnd', $data) ? Data::nullableBool($data, 'dnd') : Absent::Field,
            forwardInternal: array_key_exists('forward_internal', $data) ? Data::nullableBool($data, 'forward_internal') : Absent::Field,
            forwardExternal: array_key_exists('forward_external', $data) ? Data::nullableBool($data, 'forward_external') : Absent::Field,
            spyMonitor: array_key_exists('spy_monitor', $data) ? Data::nullableBool($data, 'spy_monitor') : Absent::Field,
            spyMonitored: array_key_exists('spy_monitored', $data) ? Data::nullableBool($data, 'spy_monitored') : Absent::Field,
            subscribe: array_key_exists('subscribe', $data) ? Data::nullableBool($data, 'subscribe') : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->dnd instanceof Absent) {
            $out['dnd'] = $this->dnd;
        }
        if (!$this->forwardInternal instanceof Absent) {
            $out['forward_internal'] = $this->forwardInternal;
        }
        if (!$this->forwardExternal instanceof Absent) {
            $out['forward_external'] = $this->forwardExternal;
        }
        if (!$this->spyMonitor instanceof Absent) {
            $out['spy_monitor'] = $this->spyMonitor;
        }
        if (!$this->spyMonitored instanceof Absent) {
            $out['spy_monitored'] = $this->spyMonitored;
        }
        if (!$this->subscribe instanceof Absent) {
            $out['subscribe'] = $this->subscribe;
        }
        return $out;
    }
}
