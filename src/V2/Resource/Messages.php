<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Model\MessageTemplateRequest;
use WonitTecnologia\Interage\V2\Model\MessageTemplateSent;

/**
 * Template avulso (POST /messages), fora de conversa.
 */
final class Messages extends Resource
{
    /**
     * Envia um template fora de conversa. A resposta do contato em até 24 h reabre a conversa
     * com o mesmo protocolo. Repetir o pedido envia de novo: no PROVIDER_UNAVAILABLE (503) o
     * envio pode ter chegado.
     */
    public function sendTemplate(MessageTemplateRequest $in): MessageTemplateSent
    {
        return MessageTemplateSent::fromArray($this->obj($this->chamar('messages.sendTemplate', [], $in->toArray())));
    }
}
