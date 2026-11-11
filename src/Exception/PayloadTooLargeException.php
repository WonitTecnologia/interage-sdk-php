<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * 413 — corpo maior que o aceito (ex.: CSV de campanha acima de 20 MB).
 */
class PayloadTooLargeException extends ApiException
{
}
