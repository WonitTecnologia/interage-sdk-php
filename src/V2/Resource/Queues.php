<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Queue;
use WonitTecnologia\Interage\V2\Page;

/**
 * Filas de chat e de voz (/queues). Só as dos canais licenciados.
 */
final class Queues extends Resource
{
    /**
     * Uma página de filas.
     *
     * @param string|null $channel chat ou voice.
     * @param string|null $sort   Campo da ordenação: name (padrão). Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<Queue>
     */
    public function list(?string $channel = null, ?bool $active = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('queues.list', ['channel' => $channel, 'active' => $active, 'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order], Queue::fromArray(...));
    }

    /** @return \Generator<int, Queue> */
    public function all(?string $channel = null, ?bool $active = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($channel, $active, $pageSize, $c, $sort, $order));
    }
}
