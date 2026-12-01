<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

/**
 * Uma página de uma lista. nextCursor null = não há próxima (só vem quando há mais itens). Para
 * a próxima página, repita os mesmos filtros e a mesma ordenação: o cursor só vale na consulta
 * que o gerou.
 *
 * @template T
 */
final class Page
{
    /**
     * @param list<T> $items
     * @param int|null $total Total de itens do filtro. Só vem na primeira página (null nas seguintes).
     */
    public function __construct(
        public readonly array $items,
        public readonly ?string $nextCursor,
        public readonly int $pageSize,
        public readonly ?int $total,
    ) {
    }

    public function hasNext(): bool
    {
        return $this->nextCursor !== null && $this->nextCursor !== '';
    }
}
