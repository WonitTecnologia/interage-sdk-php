<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * FieldError é um item de errors: o campo (caminho no corpo ou nome do parâmetro) e o motivo.
 * Sem field quando a recusa é do corpo inteiro.
 */
final class FieldError
{
    /**
     * @param string $message
     * @param string|null $field
     */
    public function __construct(
        public readonly string $message,
        public readonly ?string $field = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Data::string($data, 'message'),
            field: Data::nullableString($data, 'field'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        if (!Data::empty($this->field)) {
            $out['field'] = $this->field;
        }
        $out['message'] = $this->message;
        return $out;
    }
}
