<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Exception;

use WonitTecnologia\Interage\Exception\InterageException;
use WonitTecnologia\Interage\Http\Response;
use WonitTecnologia\Interage\V2\ErrorCode;
use WonitTecnologia\Interage\V2\Model\FieldError;
use WonitTecnologia\Interage\V2\RateLimit;

/**
 * Erro devolvido pela API v2 (RFC 9457, application/problem+json).
 *
 *     try {
 *         $cli->conversations->start($pedido);
 *     } catch (ApiException $e) {
 *         if ($e->is(ErrorCode::CONVERSATION_ALREADY_ACTIVE)) {
 *             $protocolo = $e->extra('protocol');
 *         }
 *     }
 *
 * Decida pelo errorCode, não pelo texto de detail.
 */
final class ApiException extends \RuntimeException implements InterageException
{
    private const MEMBROS_DO_PROBLEMA = ['type', 'title', 'status', 'detail', 'code', 'errors', 'instance'];

    /**
     * @param int                  $status     Status HTTP.
     * @param string               $errorCode  Código estável (ErrorCode::*). Vazio quando a resposta não veio no formato da API (proxy, página de erro).
     * @param string               $title      Título do código, em pt-BR.
     * @param string               $detail     Explicação do caso, em pt-BR.
     * @param list<FieldError>     $errors     Todos os campos recusados (VALIDATION_ERROR).
     * @param array<string, mixed> $extras     Membros a mais do código (ex.: protocol no CONVERSATION_ALREADY_ACTIVE).
     * @param int|null             $retryAfter Segundos até poder repetir (header Retry-After), em 429 e 503.
     */
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        public readonly string $title,
        public readonly string $detail,
        public readonly array $errors = [],
        public readonly array $extras = [],
        public readonly ?int $retryAfter = null,
        public readonly ?RateLimit $rateLimit = null,
    ) {
        $msg = sprintf('interage: %d %s', $status, $errorCode !== '' ? $errorCode : $title);
        if ($detail !== '') {
            $msg .= ': ' . $detail;
        }
        parent::__construct($msg, $status);
    }

    /** Informa se o erro tem o código (ErrorCode::*). */
    public function is(string $errorCode): bool
    {
        return $this->errorCode === $errorCode;
    }

    /** Um membro extra do erro (ex.: extra('protocol')), ou null. */
    public function extra(string $nome): mixed
    {
        return $this->extras[$nome] ?? null;
    }

    /**
     * Falha de comunicação com o provedor do canal (PROVIDER_UNAVAILABLE): o envio não foi
     * confirmado e pode ter chegado ao contato. Consulte a mensagem antes de repetir.
     */
    public function isProviderUnavailable(): bool
    {
        return $this->is(ErrorCode::PROVIDER_UNAVAILABLE);
    }

    /** @internal */
    public static function fromResponse(Response $resp): self
    {
        $retry = $resp->header('Retry-After');
        $retryAfter = $retry !== null && ctype_digit(trim($retry)) ? (int) trim($retry) : null;
        $rate = null;
        if ($resp->header('X-RateLimit-Limit') !== null) {
            $rate = new RateLimit(
                (int) $resp->header('X-RateLimit-Limit'),
                (int) ($resp->header('X-RateLimit-Remaining') ?? 0),
                (int) ($resp->header('X-RateLimit-Reset') ?? 0),
                (string) ($resp->header('X-RateLimit-Scope') ?? ''),
            );
        }

        $p = json_decode($resp->body, true);
        if (is_array($p) && isset($p['code']) && is_string($p['code']) && $p['code'] !== '') {
            $erros = [];
            foreach (is_array($p['errors'] ?? null) ? $p['errors'] : [] as $f) {
                if (is_array($f)) {
                    $erros[] = FieldError::fromArray($f);
                }
            }
            $extras = array_diff_key($p, array_flip(self::MEMBROS_DO_PROBLEMA));
            return new self(
                $resp->statusCode,
                $p['code'],
                (string) ($p['title'] ?? ''),
                (string) ($p['detail'] ?? ''),
                $erros,
                $extras,
                $retryAfter,
                $rate,
            );
        }
        // Corpo fora do RFC 9457 (proxy, página de erro): o status e o começo do corpo.
        $detalhe = mb_substr(trim($resp->body), 0, 300);
        return new self($resp->statusCode, '', self::textoDoStatus($resp->statusCode), $detalhe, [], [], $retryAfter, $rate);
    }

    private static function textoDoStatus(int $status): string
    {
        return match (true) {
            $status === 404 => 'Not Found',
            $status === 429 => 'Too Many Requests',
            $status === 502 => 'Bad Gateway',
            $status === 503 => 'Service Unavailable',
            $status === 504 => 'Gateway Timeout',
            $status >= 500 => 'Server Error',
            default => 'HTTP ' . $status,
        };
    }
}
