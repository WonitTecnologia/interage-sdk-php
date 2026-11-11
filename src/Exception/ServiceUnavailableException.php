<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * 503 — indisponibilidade temporária. Nas rotas de ação (envios, ligação, campanha, lote de
 * contatos) a ação não foi executada. Aguarde $retryAfter segundos e repita.
 */
class ServiceUnavailableException extends ServerException
{
}
