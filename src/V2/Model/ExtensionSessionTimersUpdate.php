<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * PedidoTimersDeSessao: sip.session_timers do PATCH/POST.
 */
final class ExtensionSessionTimersUpdate
{
    /**
     * @param int|null|Absent $expires
     * @param int|null|Absent $minSe
     */
    public function __construct(
        public readonly int|Absent|null $expires = Absent::Field,
        public readonly int|Absent|null $minSe = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: array_key_exists('expires', $data) ? Data::nullableInt($data, 'expires') : Absent::Field,
            minSe: array_key_exists('min_se', $data) ? Data::nullableInt($data, 'min_se') : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->expires instanceof Absent) {
            $out['expires'] = $this->expires;
        }
        if (!$this->minSe instanceof Absent) {
            $out['min_se'] = $this->minSe;
        }
        return $out;
    }
}
