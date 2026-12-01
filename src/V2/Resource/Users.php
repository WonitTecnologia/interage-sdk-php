<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\User;
use WonitTecnologia\Interage\V2\Model\UserDetail;
use WonitTecnologia\Interage\V2\Page;

/**
 * Usuários (/users), com o estado no chat e na voz.
 */
final class Users extends Resource
{
    /**
     * Uma página de usuários.
     *
     * @param string|null $search      Trecho do nome ou do e-mail.
     * @param string|null $chatStatus  online, paused ou offline.
     * @param string|null $voiceStatus online, paused ou offline.
     * @param string|null $queueId     Fila de chat ou de voz (queues->list()).
     * @param string|null $sort   Campo da ordenação: name (padrão) ou email. Ao paginar, mantenha a mesma ordenação.
     * @param string|null $order  asc ou desc (null = a direção padrão da lista).
     * @return Page<User>
     */
    public function list(?string $search = null, ?string $chatStatus = null, ?string $voiceStatus = null, ?string $queueId = null, ?int $pageSize = null, ?string $cursor = null, ?string $sort = null, ?string $order = null): Page
    {
        return $this->lista('users.list', [
            'search' => $search, 'chat_status' => $chatStatus, 'voice_status' => $voiceStatus, 'queue_id' => $queueId,
            'page_size' => $pageSize, 'cursor' => $cursor, 'sort' => $sort, 'order' => $order,
        ], User::fromArray(...));
    }

    /** @return \Generator<int, User> */
    public function all(?string $search = null, ?string $chatStatus = null, ?string $voiceStatus = null, ?string $queueId = null, ?int $pageSize = null, ?string $sort = null, ?string $order = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->list($search, $chatStatus, $voiceStatus, $queueId, $pageSize, $c, $sort, $order));
    }

    /** O usuário, com as filas dinâmicas de chat e de voz. */
    public function get(string $id): UserDetail
    {
        return UserDetail::fromArray($this->obj($this->chamar('users.get', [$id])));
    }
}
