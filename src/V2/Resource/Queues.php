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
     * @return Page<Queue>
     */
    public function list(?string $channel = null, ?bool $active = null, ?int $pageSize = null, ?string $cursor = null): Page
    {
        return $this->lista('queues.list', ['channel' => $channel, 'active' => $active, 'page_size' => $pageSize, 'cursor' => $cursor], Queue::fromArray(...));
    }

    /** @return \Generator<int, Queue> */
    public function all(?string $channel = null, ?bool $active = null, ?int $pageSize = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($channel, $active, $pageSize, $c));
    }
}
