<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * 502 SEND_FAILED — o provedor (WhatsApp) recusou o envio; nada saiu. Quando houve registro,
 * internalMessageId() permite consultar o motivo em Messages::getMessageStatus().
 */
class SendFailedException extends ServerException
{
    public function internalMessageId(): ?int
    {
        $id = $this->data['internal_message_id'] ?? null;
        return is_numeric($id) ? (int) $id : null;
    }
}
