<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Template;
use WonitTecnologia\Interage\V2\Page;

/**
 * Templates de mensagem (HSM) do WhatsApp (/templates).
 */
final class Templates extends Resource
{
    /**
     * Uma página de templates.
     *
     * @param string|null $instanceId Id da instância (instances->list()).
     * @param string|null $status     O da Meta (ex.: APPROVED).
     * @param string|null $category   A da Meta (ex.: UTILITY).
     * @param string|null $type       Tipo do template (ex.: TEXT, IMAGE).
     * @param string|null $sort   Campo da ordenação: name (padrão), category ou status. Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<Template>
     */
    public function list(?string $instanceId = null, ?string $status = null, ?string $category = null, ?string $type = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('templates.list', [
            'instance_id' => $instanceId, 'status' => $status, 'category' => $category, 'type' => $type,
            'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order,
        ], Template::fromArray(...));
    }

    /** @return \Generator<int, Template> */
    public function all(?string $instanceId = null, ?string $status = null, ?string $category = null, ?string $type = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($instanceId, $status, $category, $type, $pageSize, $c, $sort, $order));
    }
}
