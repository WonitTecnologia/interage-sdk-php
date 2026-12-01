<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Internal;

use WonitTecnologia\Interage\Exception\UnexpectedResponseException;
use WonitTecnologia\Interage\Http\Request;
use WonitTecnologia\Interage\Http\Transport;
use WonitTecnologia\Interage\V2\Exception\ApiException;
use WonitTecnologia\Interage\V2\Page;

/**
 * Transporte comum a todos os recursos da v2: autenticação Bearer, corpo JSON, o envelope
 * {"data": ..., "pagination": ...} das respostas e os erros RFC 9457.
 *
 * @internal Não faz parte da API pública do SDK.
 */
final class HttpClient
{
    public function __construct(
        private readonly string $base, // https://<tenant>/api/public/v2
        private readonly string $token,
        private readonly Transport $transport,
        private readonly float $timeout,
        private readonly string $userAgent,
    ) {
    }

    /**
     * Requisição com corpo JSON (ou sem corpo). Devolve o data da resposta.
     *
     * @param array<string, mixed>       $query
     * @param array<string, mixed>|null  $body
     * @param array<string, string>      $headers
     */
    public function json(string $method, string $path, array $query = [], ?array $body = null, array $headers = []): mixed
    {
        $corpo = null;
        if ($body !== null) {
            $corpo = json_encode($body === [] ? new \stdClass() : $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
            $headers['Content-Type'] = 'application/json';
        }
        return $this->send($method, $path, $query, $corpo, $headers)[0];
    }

    /**
     * GET de lista: a página, com os itens montados por $map.
     *
     * @template T
     * @param array<string, mixed>       $query
     * @param callable(array<mixed>): T  $map
     * @return Page<T>
     */
    public function list(string $path, array $query, callable $map): Page
    {
        [$data, $pag] = $this->send('GET', $path, $query, null, []);
        $itens = [];
        foreach (is_array($data) ? $data : [] as $item) {
            if (is_array($item)) {
                $itens[] = $map($item);
            }
        }
        return new Page(
            $itens,
            isset($pag['next_cursor']) && $pag['next_cursor'] !== '' ? (string) $pag['next_cursor'] : null,
            (int) ($pag['page_size'] ?? 0),
            isset($pag['total']) ? (int) $pag['total'] : null,
        );
    }

    /**
     * POST multipart/form-data: campos de texto e um arquivo.
     *
     * @param array<string, string> $fields
     * @param array<string, string> $headers
     */
    public function multipart(string $path, array $fields, string $fileField, string $fileName, string $content, string $contentType, array $headers = []): mixed
    {
        $limite = 'interage-' . bin2hex(random_bytes(16));
        $corpo = '';
        foreach ($fields as $nome => $valor) {
            $corpo .= '--' . $limite . "\r\n"
                . 'Content-Disposition: form-data; name="' . self::aspas($nome) . '"' . "\r\n\r\n"
                . $valor . "\r\n";
        }
        $corpo .= '--' . $limite . "\r\n"
            . 'Content-Disposition: form-data; name="' . self::aspas($fileField) . '"; filename="' . self::aspas($fileName) . '"' . "\r\n"
            . 'Content-Type: ' . $contentType . "\r\n\r\n"
            . $content . "\r\n"
            . '--' . $limite . "--\r\n";
        $headers['Content-Type'] = 'multipart/form-data; boundary=' . $limite;
        return $this->send('POST', $path, [], $corpo, $headers)[0];
    }

    /**
     * @param array<string, mixed>  $query
     * @param array<string, string> $headers
     * @return array{0: mixed, 1: array<mixed>|null} data e pagination
     */
    private function send(string $method, string $path, array $query, ?string $body, array $headers): array
    {
        $url = $this->base . $path;
        $q = self::query($query);
        if ($q !== '') {
            $url .= '?' . $q;
        }
        $headers = [
            'Accept' => 'application/json',
            'User-Agent' => $this->userAgent,
            'Authorization' => 'Bearer ' . $this->token,
        ] + $headers;

        $resp = $this->transport->send(new Request($method, $url, $headers, $body, $this->timeout));
        if ($resp->statusCode >= 400) {
            throw ApiException::fromResponse($resp);
        }
        if (trim($resp->body) === '') {
            return [null, null];
        }
        try {
            $env = json_decode($resp->body, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException $e) {
            throw new UnexpectedResponseException('interage: resposta da API não é JSON válido: ' . $e->getMessage(), 0, $e);
        }
        if (!is_array($env)) {
            throw new UnexpectedResponseException('interage: resposta fora do formato esperado');
        }
        $pag = isset($env['pagination']) && is_array($env['pagination']) ? $env['pagination'] : null;
        return [$env['data'] ?? null, $pag];
    }

    /**
     * Monta a query: null e "" não vão; bool vira true/false; data vira RFC 3339.
     *
     * @param array<string, mixed> $query
     */
    private static function query(array $query): string
    {
        $partes = [];
        foreach ($query as $k => $v) {
            if ($v === null || $v === '') {
                continue;
            }
            $v = match (true) {
                is_bool($v) => $v ? 'true' : 'false',
                $v instanceof \DateTimeInterface => $v->format(\DATE_RFC3339),
                default => (string) $v,
            };
            $partes[] = rawurlencode($k) . '=' . rawurlencode($v);
        }
        return implode('&', $partes);
    }

    private static function aspas(string $v): string
    {
        return str_replace(['"', "\r", "\n"], ['%22', '%0D', '%0A'], $v);
    }
}
