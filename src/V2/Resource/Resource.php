<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Resource;

use WonitTecnologia\Interage\V2\Internal\HttpClient;
use WonitTecnologia\Interage\V2\Internal\Routes;
use WonitTecnologia\Interage\V2\Page;

/**
 * Base dos recursos: o transporte e o percurso de todas as páginas.
 *
 * @internal
 */
abstract class Resource
{
    public function __construct(protected readonly HttpClient $http)
    {
    }

    /** @return array<mixed> */
    protected function obj(mixed $data): array
    {
        return is_array($data) ? $data : [];
    }

    /**
     * Percorre todas as páginas, pedindo a próxima só quando a anterior acaba.
     *
     * @template T
     * @param callable(?string): Page<T> $pagina recebe o cursor (null = primeira)
     * @return \Generator<int, T>
     */
    protected static function todas(callable $pagina): \Generator
    {
        $cursor = null;
        do {
            $p = $pagina($cursor);
            foreach ($p->items as $item) {
                yield $item;
            }
            $cursor = $p->nextCursor;
        } while ($p->hasNext());
    }

    /** @param array<string, mixed> $query */
    protected function lista(string $rota, array $query, callable $map, string|int ...$param): Page
    {
        return $this->http->list(Routes::get($rota)->path(...$param), $query, $map);
    }

    /**
     * @param array<string, mixed>|null $body
     * @param array<string, mixed>      $query
     * @param array<string, string>     $headers
     */
    protected function chamar(string $rota, array $param = [], ?array $body = null, array $query = [], array $headers = []): mixed
    {
        $r = Routes::get($rota);
        return $this->http->json($r->method, $r->path(...$param), $query, $body, $headers);
    }
}
