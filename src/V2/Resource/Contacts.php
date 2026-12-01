<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Contact;
use WonitTecnologia\Interage\V2\Model\ContactBatchRequest;
use WonitTecnologia\Interage\V2\Model\ContactBatchResult;
use WonitTecnologia\Interage\V2\Model\ContactCreate;
use WonitTecnologia\Interage\V2\Model\ContactUpdate;
use WonitTecnologia\Interage\V2\Page;

/**
 * Contatos (/contacts): lista, detalhe, criar, alterar, excluir e lote.
 */
final class Contacts extends Resource
{
    /**
     * Uma página de contatos.
     *
     * @param string|null $search Busca geral (nome, empresa, e-mail, telefone).
     * @param string|null $name   Nome ou empresa (contém).
     * @param string|null $phone  Número de telefone.
     * @param int|null    $group  Id do grupo de contatos.
     * @param string|null $sort   Campo da ordenação: name (padrão) ou created_at. Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<Contact>
     */
    public function list(?string $search = null, ?string $name = null, ?string $phone = null, ?int $group = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('contacts.list', [
            'search' => $search, 'name' => $name, 'phone' => $phone, 'group' => $group,
            'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order,
        ], Contact::fromArray(...));
    }

    /**
     * Todos os contatos do filtro, página a página.
     *
     * @return \Generator<int, Contact>
     */
    public function all(?string $search = null, ?string $name = null, ?string $phone = null, ?int $group = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($search, $name, $phone, $group, $pageSize, $c, $sort, $order));
    }

    /** O contato pelo id. */
    public function get(string $id): Contact
    {
        return Contact::fromArray($this->obj($this->chamar('contacts.get', [$id])));
    }

    /** Cria o contato. Identidade já usada em outro contato: CONTACT_ALREADY_EXISTS. */
    public function create(ContactCreate $in): Contact
    {
        return Contact::fromArray($this->obj($this->chamar('contacts.create', [], $in->toArray())));
    }

    /** Altera o contato: só os campos passados mudam (null limpa). */
    public function update(string $id, ContactUpdate $in): Contact
    {
        return Contact::fromArray($this->obj($this->chamar('contacts.update', [$id], $in->toArray())));
    }

    /** Exclui o contato. */
    public function delete(string $id): void
    {
        $this->chamar('contacts.delete', [$id]);
    }

    /** Cria ou atualiza até 500 contatos de uma vez, com a política de colisão. */
    public function batch(ContactBatchRequest $in): ContactBatchResult
    {
        return ContactBatchResult::fromArray($this->obj($this->chamar('contacts.batch', [], $in->toArray())));
    }
}
