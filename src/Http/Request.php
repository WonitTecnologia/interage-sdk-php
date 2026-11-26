<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Http;

/**
 * Requisição HTTP já montada pelo SDK, entregue ao {@see Transport}.
 */
final class Request
{
    /**
     * @param array<string, string> $headers
     * @param float                 $timeout        Tempo máximo da requisição, em segundos.
     * @param float                 $connectTimeout Tempo máximo para abrir a conexão, em segundos.
     */
    public function __construct(
        public readonly string $method,
        public readonly string $url,
        public readonly array $headers,
        public readonly ?string $body,
        public readonly float $timeout,
        public readonly float $connectTimeout = 10.0,
    ) {
    }
}
