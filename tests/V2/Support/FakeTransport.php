<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Tests\V2\Support;

use WonitTecnologia\Interage\Http\Request;
use WonitTecnologia\Interage\Http\Response;
use WonitTecnologia\Interage\Http\Transport;

/**
 * Transporte em memória da v2: registra as requisições e devolve as respostas enfileiradas.
 */
final class FakeTransport implements Transport
{
    /** @var list<Request> */
    public array $requests = [];

    /** @var list<Response> */
    private array $fila = [];

    /**
     * Resposta de sucesso no envelope da v2.
     *
     * @param array<string, mixed>|null $pagination
     * @param array<string, string>     $headers
     */
    public function data(mixed $data, int $status = 200, ?array $pagination = null, array $headers = []): self
    {
        $corpo = ['data' => $data];
        if ($pagination !== null) {
            $corpo['pagination'] = $pagination;
        }
        $this->fila[] = new Response($status, $headers, json_encode($corpo, JSON_THROW_ON_ERROR));
        return $this;
    }

    /** @param array<string, string> $headers */
    public function raw(int $status, string $body, array $headers = []): self
    {
        $this->fila[] = new Response($status, $headers, $body);
        return $this;
    }

    public function send(Request $request): Response
    {
        $this->requests[] = $request;
        return array_shift($this->fila) ?? throw new \LogicException('sem resposta para ' . $request->method . ' ' . $request->url);
    }

    public function last(): Request
    {
        $r = end($this->requests);
        return $r !== false ? $r : throw new \LogicException('nenhuma requisição');
    }

    /** @return array<mixed> */
    public function lastJson(): array
    {
        return json_decode((string) $this->last()->body, true, 512, JSON_THROW_ON_ERROR);
    }

    /** @return array<string, string> */
    public function lastQuery(): array
    {
        parse_str((string) parse_url($this->last()->url, PHP_URL_QUERY), $q);
        return $q;
    }
}
