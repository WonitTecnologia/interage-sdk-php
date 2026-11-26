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
     * @return Page<Instance>
     */
    public function list(?string $channelType = null, ?bool $active = null, ?int $pageSize = null, ?string $cursor = null): Page
    {
        return $this->lista('instances.list', ['channel_type' => $channelType, 'active' => $active, 'page_size' => $pageSize, 'cursor' => $cursor], Instance::fromArray(...));
    }

    /** @return \Generator<int, Instance> */
    public function all(?string $channelType = null, ?bool $active = null, ?int $pageSize = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($channelType, $active, $pageSize, $c));
    }
}
