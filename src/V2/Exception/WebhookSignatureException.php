<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Exception;

use WonitTecnologia\Interage\Exception\InterageException;

/**
 * Assinatura do webhook inválida, ausente ou fora da tolerância de tempo. Responda 401 e não
 * processe o corpo.
 */
final class WebhookSignatureException extends \RuntimeException implements InterageException
{
    /** @param bool $expired true quando a assinatura confere, mas o horário está fora da tolerância. */
    public function __construct(string $message, public readonly bool $expired = false)
    {
        parent::__construct($message);
    }
}
