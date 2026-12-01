<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Instance;
use WonitTecnologia\Interage\V2\Page;

/**
 * Canais (instâncias) do omnichannel (/instances).
 */
final class Instances extends Resource
{
    /**
     * Uma página de instâncias.
     *
     * @param string|null $channelType whatsapp, instagram, facebook ou telegram.
     * @param bool|null   $active      Só as ativas (true) ou só as inativas (false); null = todas.
     * @param string|null $sort   Campo da ordenação: name (padrão), source ou channel_type. Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<Instance>
     */
    public function list(?string $channelType = null, ?bool $active = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('instances.list', ['channel_type' => $channelType, 'active' => $active, 'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order], Instance::fromArray(...));
    }

    /** @return \Generator<int, Instance> */
    public function all(?string $channelType = null, ?bool $active = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($channelType, $active, $pageSize, $c, $sort, $order));
    }
}
