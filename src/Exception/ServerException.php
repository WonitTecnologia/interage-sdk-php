<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * 5xx — erro da API. {@see SendFailedException} (502) e {@see ServiceUnavailableException} (503) também são desta classe.
 */
class ServerException extends ApiException
{
}
