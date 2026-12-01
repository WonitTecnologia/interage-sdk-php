<?php

// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Model;

use WonitTecnologia\Interage\V2\Internal\Data;

/**
 * Pagination é o bloco pagination das listas.
 */
final class Pagination
{
    /**
     * @param int $pageSize
     * @param string|null $nextCursor null quando não há próxima página
     * @param int|null $total total de itens do filtro; só na primeira página (null nas seguintes)
     */
    public function __construct(
        public readonly int $pageSize,
        public readonly ?string $nextCursor = null,
        public readonly ?int $total = null,
    ) {
    }

    /**
     * @internal Monta o modelo a partir da resposta da API.
     * @param array<mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            pageSize: Data::int($data, 'page_size'),
            nextCursor: Data::nullableString($data, 'next_cursor'),
            total: Data::nullableInt($data, 'total'),
        );
    }

    /**
     * O objeto no formato JSON da API (campo ausente não vai).
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        $out['next_cursor'] = $this->nextCursor;
        $out['page_size'] = $this->pageSize;
        $out['total'] = $this->total;
        return $out;
    }
}
