<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * MessageError é o erro do envio de uma mensagem.
 */
final class MessageError
{
    /**
     * @param string|null $code
     * @param string|null $details
     */
    public function __construct(
        public readonly ?string $code = null,
        public readonly ?string $details = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: Data::nullableString($data, 'code'),
            details: Data::nullableString($data, 'details'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['code'] = $this->code;
        $out['details'] = $this->details;
        return $out;
    }
}
