<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\Conversation;
use WonitTecnologia\Interage\V2\Model\ConversationDetail;
use WonitTecnologia\Interage\V2\Model\ConversationStarted;
use WonitTecnologia\Interage\V2\Model\ConversationStartRequest;
use WonitTecnologia\Interage\V2\Model\ConversationTransferRequest;
use WonitTecnologia\Interage\V2\Model\Message;
use WonitTecnologia\Interage\V2\Model\MessageDetail;
use WonitTecnologia\Interage\V2\Model\MessageFileLink;
use WonitTecnologia\Interage\V2\Model\MessageSendRequest;
use WonitTecnologia\Interage\V2\Page;

/**
 * Conversas (/conversations): em andamento, histórico, detalhe, mensagens, iniciar, enviar,
 * encerrar e transferir.
 *
 * Filtros comuns às duas listas: channelType (whatsapp, instagram, facebook, telegram, webchat
 * ou email), instanceId, queueId (fila de chat), agentId (usuário atendente) e contactId.
 */
final class Conversations extends Resource
{
    /**
     * Uma página do histórico (encerradas). from e to são pelo encerramento, obrigatórios (to exclusivo).
     *
     * @return Page<Conversation>
     */
    public function list(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $channelType = null,
        ?string $instanceId = null,
        ?string $queueId = null,
        ?string $agentId = null,
        ?string $contactId = null,
        ?int $pageSize = null,
        ?string $cursor = null,
    ): Page {
        return $this->lista('conversations.list', [
            'from' => $from, 'to' => $to,
            ...self::filtro($channelType, $instanceId, $queueId, $agentId, $contactId),
            'page_size' => $pageSize, 'cursor' => $cursor,
        ], Conversation::fromArray(...));
    }

    /** @return \Generator<int, Conversation> */
    public function all(
        \DateTimeInterface $from,
        \DateTimeInterface $to,
        ?string $channelType = null,
        ?string $instanceId = null,
        ?string $queueId = null,
        ?string $agentId = null,
        ?string $contactId = null,
        ?int $pageSize = null,
    ): \Generator {
        return self::todas(fn (?string $c): Page => $this->list($from, $to, $channelType, $instanceId, $queueId, $agentId, $contactId, $pageSize, $c));
    }

    /**
     * Uma página das conversas em andamento.
     *
     * @param string|null $status bot, ai_agent, queue, attending ou coex.
     * @return Page<Conversation>
     */
    public function listActive(
        ?string $status = null,
        ?string $channelType = null,
        ?string $instanceId = null,
        ?string $queueId = null,
        ?string $agentId = null,
        ?string $contactId = null,
        ?int $pageSize = null,
        ?string $cursor = null,
    ): Page {
        return $this->lista('conversations.active', [
            'status' => $status,
            ...self::filtro($channelType, $instanceId, $queueId, $agentId, $contactId),
            'page_size' => $pageSize, 'cursor' => $cursor,
        ], Conversation::fromArray(...));
    }

    /** @return \Generator<int, Conversation> */
    public function allActive(
        ?string $status = null,
        ?string $channelType = null,
        ?string $instanceId = null,
        ?string $queueId = null,
        ?string $agentId = null,
        ?string $contactId = null,
        ?int $pageSize = null,
    ): \Generator {
        return self::todas(fn (?string $c): Page => $this->listActive($status, $channelType, $instanceId, $queueId, $agentId, $contactId, $pageSize, $c));
    }

    /** O detalhe da conversa pelo protocolo. */
    public function get(string $protocol): ConversationDetail
    {
        return ConversationDetail::fromArray($this->obj($this->chamar('conversations.get', [$protocol])));
    }

    /**
     * Inicia uma conversa com um template (WhatsApp). Conversa já ativa com o contato:
     * CONVERSATION_ALREADY_ACTIVE, com o protocolo dela em $e->extra('protocol').
     */
    public function start(ConversationStartRequest $in): ConversationStarted
    {
        return ConversationStarted::fromArray($this->obj($this->chamar('conversations.start', [], $in->toArray())));
    }

    /** Encerra a conversa. classification: uma das opções da fila (null se a fila não exige). */
    public function close(string $protocol, ?string $classification = null): ConversationDetail
    {
        $corpo = $classification !== null ? ['classification' => $classification] : [];
        return ConversationDetail::fromArray($this->obj($this->chamar('conversations.close', [$protocol], $corpo)));
    }

    /** Transfere para uma fila, para um usuário ou para os dois. */
    public function transfer(string $protocol, ConversationTransferRequest $in): ConversationDetail
    {
        return ConversationDetail::fromArray($this->obj($this->chamar('conversations.transfer', [$protocol], $in->toArray())));
    }

    /**
     * Uma página do histórico de mensagens, em ordem cronológica.
     *
     * @return Page<Message>
     */
    public function listMessages(string $protocol, ?int $pageSize = null, ?string $cursor = null): Page
    {
        return $this->lista('conversations.messages', ['page_size' => $pageSize, 'cursor' => $cursor], Message::fromArray(...), $protocol);
    }

    /** @return \Generator<int, Message> */
    public function allMessages(string $protocol, ?int $pageSize = null): \Generator
    {
        return self::todas(fn (?string $c): Page => $this->listMessages($protocol, $pageSize, $c));
    }

    /** A mensagem, com status e erro de entrega. */
    public function getMessage(string $protocol, int $id): MessageDetail
    {
        return MessageDetail::fromArray($this->obj($this->chamar('conversations.message', [$protocol, $id])));
    }

    /**
     * Envia uma mensagem livre na conversa (WhatsApp, dentro da janela de 24 h). Repetir o
     * pedido envia de novo: no PROVIDER_UNAVAILABLE (503), consulte a mensagem do extra
     * message_id antes.
     */
    public function sendMessage(string $protocol, MessageSendRequest $in): MessageDetail
    {
        return MessageDetail::fromArray($this->obj($this->chamar('conversations.sendMessage', [$protocol], $in->toArray())));
    }

    /** Gera o link temporário do arquivo da mensagem (media->downloadable). expiresIn null usa o padrão da API. */
    public function fileLink(string $protocol, int $id, ?int $expiresIn = null): MessageFileLink
    {
        $corpo = $expiresIn !== null ? ['expires_in' => $expiresIn] : [];
        return MessageFileLink::fromArray($this->obj($this->chamar('conversations.fileLink', [$protocol, $id], $corpo)));
    }

    /** @return array<string, ?string> */
    private static function filtro(?string $channelType, ?string $instanceId, ?string $queueId, ?string $agentId, ?string $contactId): array
    {
        return [
            'channel_type' => $channelType, 'instance_id' => $instanceId, 'queue_id' => $queueId,
            'agent_id' => $agentId, 'contact_id' => $contactId,
        ];
    }
}
