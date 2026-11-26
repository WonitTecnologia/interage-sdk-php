<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

/**
 * 403 — a rota não foi liberada para o token, falta a ação exigida (leitura, listagem, criação,
 * alteração ou remoção), o cliente está desativado ou o módulo da rota não está licenciado.
 * $apiMessage diz qual. Trocar de token não resolve.
 */
class ForbiddenException extends ApiException
{
}
