<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactBatchItemResult é o resultado de um contato do lote.
 */
final class ContactBatchItemResult
{
    /**
     * @param int $index posição no contacts enviado (base 0)
     * @param string $status Valores: created, existing, updated, error.
     * @param string|null $contactId null quando o item falhou
     * @param string|null $message motivo do erro ou aviso
     * @param string|null $field campo recusado, no item com erro de validação
     */
    public function __construct(
        public readonly int $index,
        public readonly string $status,
        public readonly ?string $contactId = null,
        public readonly ?string $message = null,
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
            index: Data::int($data, 'index'),
            status: Data::string($data, 'status'),
            contactId: Data::nullableString($data, 'contact_id'),
            message: Data::nullableString($data, 'message'),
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
        $out['index'] = $this->index;
        $out['status'] = $this->status;
        $out['contact_id'] = $this->contactId;
        $out['message'] = $this->message;
        $out['field'] = $this->field;
        return $out;
    }
}
