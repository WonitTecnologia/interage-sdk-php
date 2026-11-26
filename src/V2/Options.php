<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2;

use WonitTecnologia\Interage\Http\Transport;

/**
 * Opções do cliente da v2. Todos os campos são opcionais.
 */
final class Options
{
    /**
     * @param float          $timeout   Tempo máximo de cada requisição, em segundos.
     * @param bool           $insecure  Usa http:// quando a baseUrl vem sem esquema (desenvolvimento local).
     * @param Transport|null $transport Transporte HTTP próprio (proxy, cliente do seu framework,
     *                                  testes). Padrão: CurlTransport.
     */
    public function __construct(
        public readonly float $timeout = 30.0,
        public readonly bool $insecure = false,
        public readonly ?Transport $transport = null,
    ) {
    }
}
