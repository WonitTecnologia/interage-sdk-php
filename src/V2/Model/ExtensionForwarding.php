<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ExtensionForwarding do ramal; null quando o desvio está desligado.
 */
final class ExtensionForwarding
{
    /**
     * @param string|null $always
     * @param string|null $noAnswer
     * @param string|null $busy
     */
    public function __construct(
        public readonly ?string $always = null,
        public readonly ?string $noAnswer = null,
        public readonly ?string $busy = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            always: Data::nullableString($data, 'always'),
            noAnswer: Data::nullableString($data, 'no_answer'),
            busy: Data::nullableString($data, 'busy'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['always'] = $this->always;
        $out['no_answer'] = $this->noAnswer;
        $out['busy'] = $this->busy;
        return $out;
    }
}
