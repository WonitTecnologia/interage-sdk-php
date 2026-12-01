<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Extension;
use WonitTecnologia\Interage\V2\Model\ExtensionCreate;
use WonitTecnologia\Interage\V2\Model\ExtensionCreated;
use WonitTecnologia\Interage\V2\Model\ExtensionDetail;
use WonitTecnologia\Interage\V2\Model\ExtensionForwardingRequest;
use WonitTecnologia\Interage\V2\Model\ExtensionPasswordResponse;
use WonitTecnologia\Interage\V2\Model\ExtensionUpdate;
use WonitTecnologia\Interage\V2\Model\SipCredentials;
use WonitTecnologia\Interage\V2\Page;

/**
 * Ramais (/extensions): lista, detalhe, criar, alterar, excluir, não perturbe, desvios e senha SIP.
 */
final class Extensions extends Resource
{
    /**
     * Uma página de ramais.
     *
     * @param string|null $search Número (começa com) ou nome (contém).
     * @param string|null $status offline, in_call, dnd ou online.
     * @param string|null $sort   Campo da ordenação: number (padrão) ou name. Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<Extension>
     */
    public function list(?string $search = null, ?string $status = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('extensions.list', ['search' => $search, 'status' => $status, 'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order], Extension::fromArray(...));
    }

    /**
     * Todos os ramais do filtro, página a página.
     *
     * @return \Generator<int, Extension>
     */
    public function all(?string $search = null, ?string $status = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($search, $status, $pageSize, $c, $sort, $order));
    }

    /** O detalhe do ramal pelo número. */
    public function get(string $number): ExtensionDetail
    {
        return ExtensionDetail::fromArray($this->obj($this->chamar('extensions.get', [$number])));
    }

    /** Cria o ramal. A senha SIP só aparece nesta resposta (sipCredentials). */
    public function create(ExtensionCreate $in): ExtensionCreated
    {
        return ExtensionCreated::fromArray($this->obj($this->chamar('extensions.create', [], $in->toArray())));
    }

    /** Altera o ramal: só os campos passados mudam (null limpa ou desliga). */
    public function update(string $number, ExtensionUpdate $in): ExtensionDetail
    {
        return ExtensionDetail::fromArray($this->obj($this->chamar('extensions.update', [$number], $in->toArray())));
    }

    /** Exclui o ramal. force exclui mesmo vinculado a usuário ou fila (EXTENSION_IN_USE sem ele). */
    public function delete(string $number, bool $force = false): void
    {
        $this->chamar('extensions.delete', [$number], null, $force ? ['force' => true] : []);
    }

    /** Liga ou desliga o não perturbe. */
    public function setDnd(string $number, bool $enabled): ExtensionDetail
    {
        return ExtensionDetail::fromArray($this->obj($this->chamar('extensions.dnd', [$number], ['enabled' => $enabled])));
    }

    /** Altera os desvios: destino liga, null desliga, campo não passado fica como está. */
    public function setForwarding(string $number, ExtensionForwardingRequest $in): ExtensionDetail
    {
        return ExtensionDetail::fromArray($this->obj($this->chamar('extensions.forwarding', [$number], $in->toArray())));
    }

    /** Gera uma senha SIP nova. A anterior para na hora; a nova só aparece aqui. */
    public function resetPassword(string $number): SipCredentials
    {
        return ExtensionPasswordResponse::fromArray($this->obj($this->chamar('extensions.password', [$number])))->sipCredentials;
    }
}
