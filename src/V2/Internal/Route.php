<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Internal;

/**
 * Uma operação da API v2: método e caminho relativo a /api/public/v2, com {param}. Routes lista
 * todas; o teste confere que a lista casa com o openapi.json da v2.
 *
 * @internal Não faz parte da API pública do SDK.
 */
final class Route
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
    ) {
    }

    /** O caminho com os {param} trocados pelos valores, na ordem, já escapados. */
    public function path(string|int ...$valores): string
    {
        $p = $this->path;
        foreach ($valores as $v) {
            $p = (string) preg_replace('/\{[^}]+\}/', rawurlencode(trim((string) $v)), $p, 1);
        }
        return $p;
    }
}
