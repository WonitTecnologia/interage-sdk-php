<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * 410 — o recurso existiu e não volta mais (ex.: gravação arquivada pela política de retenção). Não adianta repetir.
 */
class GoneException extends ApiException
{
}
