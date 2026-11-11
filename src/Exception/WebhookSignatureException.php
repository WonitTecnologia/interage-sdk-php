<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * Assinatura do webhook ausente, malformada, fora da tolerância de tempo ou que não confere
 * com nenhum dos segredos informados. Responda 401 e descarte a entrega.
 */
class WebhookSignatureException extends \RuntimeException implements InterageException
{
}
