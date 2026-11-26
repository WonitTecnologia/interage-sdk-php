<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Internal;

use WonitTecnologia\Interage\Exception\ApiException;
use WonitTecnologia\Interage\Exception\UnexpectedResponseException;
use WonitTecnologia\Interage\Http\Request;
use WonitTecnologia\Interage\Http\Response;
use WonitTecnologia\Interage\Http\Transport;
use WonitTecnologia\Interage\Model\RateLimit;
use WonitTecnologia\Interage\ResponseInfo;

/**
 * Transporte interno compartilhado por todos os domínios. Centraliza
 * autenticação, montagem das requisições, unwrap do envelope
 * {code,status,message,data} e tratamento de erros HTTP.
 *
 * @internal Não faz parte da API pública do SDK.
 */
final class HttpClient
{
    /**
     * @param (\Closure(ResponseInfo): void)|null $onResponse
     */
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
        private readonly Transport $transport,
        private readonly float $timeout,
        private readonly string $userAgent,
        private readonly float $connectTimeout = 10.0,
        private readonly ?\Closure $onResponse = null,
    ) {
    }

    /**
     * @param array<string, scalar|null> $query
     * @return array<mixed> O campo `data` do envelope.
     */
    public function get(string $path, array $query = []): array
    {
        return $this->send('GET', $path, $query, null, null, [])->requireData();
    }

    /**
     * @param array<mixed>|null          $body  Corpo JSON (null = sem corpo).
     * @param array<string, scalar|null> $query
     * @return array<mixed>
     */
    public function post(string $path, ?array $body = null, array $query = []): array
    {
        return $this->postWithResult($path, $body, $query)->requireData();
    }

    /**
     * POST que também devolve status e headers (Idempotency-Replayed).
     *
     * @param array<mixed>|null          $body
     * @param array<string, scalar|null> $query
     */
    public function postWithResult(string $path, ?array $body = null, array $query = [], ?string $idempotencyKey = null): HttpResult
    {
        [$json, $contentType] = $this->json($body);
        return $this->send('POST', $path, $query, $json, $contentType, self::idempotency($idempotencyKey));
    }

    /**
     * @param array<mixed>|null $body
     * @return array<mixed>
     */
    public function patch(string $path, ?array $body = null): array
    {
        [$json, $contentType] = $this->json($body);
        return $this->send('PATCH', $path, [], $json, $contentType, [])->requireData();
    }

    public function delete(string $path): void
    {
        $this->send('DELETE', $path, [], null, null, []);
    }

    /**
     * POST multipart/form-data com campos de texto e um arquivo.
     *
     * @param array<string, string> $fields
     */
    public function postMultipart(
        string $path,
        array $fields,
        string $fileField,
        string $fileName,
        string $fileContent,
        string $fileContentType,
        ?string $idempotencyKey = null,
    ): HttpResult {
        $boundary = 'interage-' . bin2hex(random_bytes(16));
        $body = '';
        foreach ($fields as $name => $value) {
            $body .= '--' . $boundary . "\r\n"
                . 'Content-Disposition: form-data; name="' . self::quote($name) . '"' . "\r\n\r\n"
                . $value . "\r\n";
        }
        $body .= '--' . $boundary . "\r\n"
            . 'Content-Disposition: form-data; name="' . self::quote($fileField) . '"; filename="' . self::quote($fileName) . '"' . "\r\n"
            . 'Content-Type: ' . $fileContentType . "\r\n\r\n"
            . $fileContent . "\r\n"
            . '--' . $boundary . "--\r\n";

        return $this->send('POST', $path, [], $body, 'multipart/form-data; boundary=' . $boundary, self::idempotency($idempotencyKey));
    }

    /**
     * @param array<string, scalar|null> $query
     * @param array<string, string>      $extraHeaders
     */
    private function send(string $method, string $path, array $query, ?string $body, ?string $contentType, array $extraHeaders): HttpResult
    {
        $url = $this->baseUrl . $path;
        $query = array_filter($query, static fn ($v): bool => $v !== null && $v !== '');
        if ($query !== []) {
            $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        }

        $headers = [
            'Accept' => 'application/json',
            'User-Agent' => $this->userAgent,
            'Authorization' => 'Token ' . $this->token,
        ];
        if ($contentType !== null) {
            $headers['Content-Type'] = $contentType;
        }
        $headers += $extraHeaders;

        $response = $this->transport->send(new Request($method, $url, $headers, $body, $this->timeout, $this->connectTimeout));

        $rateLimit = RateLimit::fromResponse($response);
        $replayed = strtolower((string) $response->header('Idempotency-Replayed')) === 'true';
        if ($this->onResponse !== null) {
            ($this->onResponse)(new ResponseInfo($method, $path, $response->statusCode, $rateLimit, $replayed));
        }

        if ($response->statusCode >= 400) {
            throw ApiException::fromResponse($response);
        }
        if ($response->statusCode >= 300) {
            // A API nunca redireciona: é proxy ou baseUrl errada (ex.: http em vez de https).
            throw new UnexpectedResponseException(sprintf(
                'interage: resposta inesperada da API (HTTP %d): redirecionamento para %s — confira a baseUrl (use https://)',
                $response->statusCode,
                $response->header('Location') ?? '?',
            ), $response->statusCode);
        }

        return new HttpResult($response, $replayed, self::decode($response));
    }

    /**
     * @return array<mixed>|null O `data` do envelope; null quando o corpo está vazio ou sem data.
     */
    private static function decode(Response $response): ?array
    {
        if (trim($response->body) === '') {
            return null;
        }
        try {
            $envelope = json_decode($response->body, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException $e) {
            throw new UnexpectedResponseException(
                sprintf('interage: resposta inesperada da API (HTTP %d): corpo não é JSON válido — a ação pode ter sido executada', $response->statusCode),
                $response->statusCode,
                $e,
            );
        }
        if (!is_array($envelope)) {
            throw new UnexpectedResponseException('interage: envelope da resposta em formato inesperado', $response->statusCode);
        }
        $data = $envelope['data'] ?? null;
        if ($data !== null && !is_array($data)) {
            throw new UnexpectedResponseException('interage: campo data da resposta em formato inesperado', $response->statusCode);
        }
        return $data;
    }

    /**
     * @return array<string, string>
     */
    private static function idempotency(?string $key): array
    {
        return $key === null || $key === '' ? [] : ['Idempotency-Key' => $key];
    }

    /**
     * @param array<mixed>|null $body
     * @return array{0: ?string, 1: ?string}
     */
    private function json(?array $body): array
    {
        if ($body === null) {
            return [null, null];
        }
        return [
            json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'application/json; charset=utf-8',
        ];
    }

    private static function quote(string $value): string
    {
        return str_replace(['\\', '"', "\r", "\n"], ['\\\\', '\\"', '', ''], $value);
    }
}
