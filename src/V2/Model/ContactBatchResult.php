<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * ContactBatchResult é o resultado do lote.
 */
final class ContactBatchResult
{
    /**
     * @param int $total
     * @param int $created
     * @param int $updated
     * @param int $existing
     * @param int $errors
     * @param list<ContactBatchItemResult> $items
     */
    public function __construct(
        public readonly int $total,
        public readonly int $created,
        public readonly int $updated,
        public readonly int $existing,
        public readonly int $errors,
        public readonly array $items,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            total: Data::int($data, 'total'),
            created: Data::int($data, 'created'),
            updated: Data::int($data, 'updated'),
            existing: Data::int($data, 'existing'),
            errors: Data::int($data, 'errors'),
            items: Data::list($data, 'items', ContactBatchItemResult::fromArray(...)),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['total'] = $this->total;
        $out['created'] = $this->created;
        $out['updated'] = $this->updated;
        $out['existing'] = $this->existing;
        $out['errors'] = $this->errors;
        $out['items'] = array_map(static fn (ContactBatchItemResult $i): array => $i->toArray(), $this->items);
        return $out;
    }
}
