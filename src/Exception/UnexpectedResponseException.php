<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * A API respondeu fora do contrato: redirecionamento (3xx), ou 2xx com corpo vazio, que não é
 * JSON ou sem o campo data. Com 2xx, a ação pode ter sido executada — repita só com a mesma
 * Idempotency-Key (envios e campanhas) ou depois de conferir o estado. getCode() é o status HTTP.
 */
class UnexpectedResponseException extends \UnexpectedValueException implements InterageException
{
}
