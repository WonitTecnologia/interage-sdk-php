<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\Exception;

use WonitTecnologia\Interage\Http\Response;
use WonitTecnologia\Interage\Model\RateLimit;

/**
 * Erro HTTP (status >= 400) devolvido pela API. Cada status tem uma subclasse
 * própria ({@see NotFoundException}, {@see ForbiddenException}, ...) — capture a
 * subclasse para tratar um caso específico, ou esta classe para qualquer erro da API.
 */
class ApiException extends \RuntimeException implements InterageException
{
    /**
     * @param int               $statusCode Status HTTP da resposta.
     * @param string            $apiStatus  Rótulo do erro no corpo (ex.: "NOT_FOUND", "SEND_FAILED").
     * @param string            $apiMessage Mensagem legível da API (pt-BR).
     * @param int|null          $retryAfter Segundos a esperar antes de tentar de novo (header Retry-After; 429 e 503).
     * @param string            $rawBody    Corpo bruto da resposta.
     * @param array<mixed>|null $data       Campo `data` do erro, quando a API o envia (ex.: 502 SEND_FAILED).
     * @param RateLimit|null    $rateLimit  Headers X-RateLimit-*, quando enviados.
     */
    public function __construct(
        public readonly int $statusCode,
        public readonly string $apiStatus,
        public readonly string $apiMessage,
        public readonly ?int $retryAfter,
        public readonly string $rawBody,
        public readonly ?array $data = null,
        public readonly ?RateLimit $rateLimit = null,
    ) {
        parent::__construct(
            sprintf('interage: API retornou %d (%s): %s', $statusCode, $apiStatus, $apiMessage),
            $statusCode,
        );
    }

    /**
     * Monta a exceção da subclasse correspondente ao status da resposta.
     */
    public static function fromResponse(Response $response): self
    {
        $payload = json_decode($response->body, true);
        $payload = is_array($payload) ? $payload : [];

        $apiStatus = isset($payload['status']) && is_string($payload['status']) && $payload['status'] !== ''
            ? $payload['status']
            : 'HTTP_' . $response->statusCode;
        // Corpo fora do envelope (ex.: HTML de um proxy) fica só em $rawBody.
        $apiMessage = isset($payload['message']) && is_string($payload['message']) && $payload['message'] !== ''
            ? $payload['message']
            : sprintf('resposta HTTP %d sem o envelope de erro da API', $response->statusCode);
        $data = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : null;

        $retryAfter = null;
        $header = $response->header('Retry-After');
        if ($header !== null && ctype_digit($header) && (int) $header > 0) {
            $retryAfter = (int) $header;
        }

        $class = match (true) {
            $response->statusCode === 400 => BadRequestException::class,
            $response->statusCode === 401 => UnauthorizedException::class,
            $response->statusCode === 403 => ForbiddenException::class,
            $response->statusCode === 404 => NotFoundException::class,
            $response->statusCode === 409 => ConflictException::class,
            $response->statusCode === 410 => GoneException::class,
            $response->statusCode === 413 => PayloadTooLargeException::class,
            $response->statusCode === 422 => UnprocessableEntityException::class,
            $response->statusCode === 429 => TooManyRequestsException::class,
            $response->statusCode === 502 && $apiStatus === 'SEND_FAILED' => SendFailedException::class,
            $response->statusCode === 503 => ServiceUnavailableException::class,
            $response->statusCode >= 500 => ServerException::class,
            default => self::class,
        };

        return new $class(
            $response->statusCode,
            $apiStatus,
            $apiMessage,
            $retryAfter,
            $response->body,
            $data,
            RateLimit::fromResponse($response),
        );
    }
}
