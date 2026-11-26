<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

/**
 * Uma página de uma lista. nextCursor null = não há próxima.
 *
 * @template T
 */
final class Page
{
    /**
     * @param list<T> $items
     * @param int     $total Total de itens do filtro.
     */
    public function __construct(
        public readonly array $items,
        public readonly ?string $nextCursor,
        public readonly int $pageSize,
        public readonly int $total,
    ) {
    }

    public function hasNext(): bool
    {
        return $this->nextCursor !== null && $this->nextCursor !== '';
    }
}
