<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Exception;

use WonitTecnologia\Interage\Exception\InterageException;

/**
 * Configuração ou argumento inválido, recusado pelo SDK antes de chamar a API.
 */
final class InvalidArgumentException extends \InvalidArgumentException implements InterageException
{
}
