<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Absent;
use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionForwardingRequest é o corpo de PUT .../forwarding: campo ausente fica como está,
 * null desliga.
 */
final class ExtensionForwardingRequest
{
    /**
     * @param string|null|Absent $always
     * @param string|null|Absent $noAnswer
     * @param string|null|Absent $busy
     */
    public function __construct(
        public readonly string|Absent|null $always = Absent::Field,
        public readonly string|Absent|null $noAnswer = Absent::Field,
        public readonly string|Absent|null $busy = Absent::Field,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            always: array_key_exists('always', $data) ? Data::nullableString($data, 'always') : Absent::Field,
            noAnswer: array_key_exists('no_answer', $data) ? Data::nullableString($data, 'no_answer') : Absent::Field,
            busy: array_key_exists('busy', $data) ? Data::nullableString($data, 'busy') : Absent::Field,
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!$this->always instanceof Absent) {
            $out['always'] = $this->always;
        }
        if (!$this->noAnswer instanceof Absent) {
            $out['no_answer'] = $this->noAnswer;
        }
        if (!$this->busy instanceof Absent) {
            $out['busy'] = $this->busy;
        }
        return $out;
    }
}
