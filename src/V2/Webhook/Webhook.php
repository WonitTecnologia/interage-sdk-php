<?php

declare(strict_types=1);

namespace WonitTecnologia\Interage\V2\Webhook;

use WonitTecnologia\Interage\Exception\UnexpectedResponseException;
use WonitTecnologia\Interage\V2\Exception\WebhookSignatureException;

/**
 * Recebimento do webhook: confere a assinatura e lê o lote de eventos.
 *
 *     $lote = Webhook::parse($segredo, $_SERVER['HTTP_X_INTERAGE_SIGNATURE'] ?? '', file_get_contents('php://input'));
 *     foreach ($lote->events as $evento) {
 *         if ($evento->type === Webhook::EVENT_MESSAGE_CREATED) { ... }
 *     }
 *     http_response_code(204);
 */
final class Webhook
{
    public const EVENT_MESSAGE_CREATED = 'message.created';
    public const EVENT_CONVERSATION_CLOSED = 'conversation.closed';
    public const EVENT_CALL_ENDED = 'call.ended';
    public const EVENT_CALL_RECORDING_AVAILABLE = 'call.recording_available';
    public const EVENT_EXTENSION_STATUS_CHANGED = 'extension.status_changed';
    /** Botão Testar do webhook. */
    public const EVENT_PING = 'ping';

    public const HEADER_SIGNATURE = 'X-Interage-Signature';
    /** Id único do POST (não do evento). */
    public const HEADER_DELIVERY = 'X-Interage-Delivery';

    /** Diferença máxima aceita entre o horário da assinatura e agora, em segundos. */
    public const DEFAULT_TOLERANCE = 300;

    private function __construct()
    {
    }

    /**
     * Confere o header X-Interage-Signature ("t=<unix>,v1=<hex>[,v1=...]", HMAC-SHA256 de
     * "<t>.<corpo>" com o segredo do webhook) contra o corpo cru, como chegou. Durante a troca
     * do segredo há dois v1: vale qualquer um. tolerance negativo não confere o horário.
     *
     * @throws WebhookSignatureException
     */
    public static function verifySignature(string $secret, string $header, string $body, int $tolerance = self::DEFAULT_TOLERANCE, ?int $now = null): void
    {
        $ts = null;
        $assinaturas = [];
        foreach (explode(',', $header) as $parte) {
            [$k, $v] = array_pad(explode('=', trim($parte), 2), 2, null);
            if ($v === null) {
                continue;
            }
            if ($k === 't') {
                $ts = $v;
            } elseif ($k === 'v1' && ctype_xdigit($v)) {
                $assinaturas[] = strtolower($v);
            }
        }
        if ($ts === null || !ctype_digit($ts) || $assinaturas === []) {
            throw new WebhookSignatureException('interage: assinatura do webhook inválida');
        }
        $esperada = hash_hmac('sha256', $ts . '.' . $body, $secret);
        $confere = false;
        foreach ($assinaturas as $a) {
            if (hash_equals($esperada, $a)) {
                $confere = true;
            }
        }
        if (!$confere) {
            throw new WebhookSignatureException('interage: assinatura do webhook inválida');
        }
        if ($tolerance >= 0 && abs(($now ?? time()) - (int) $ts) > $tolerance) {
            throw new WebhookSignatureException('interage: assinatura do webhook fora da tolerância de tempo', true);
        }
    }

    /**
     * Confere a assinatura e lê o lote (até 50 eventos). Nos eventos de chat e de ramal,
     * processe events na ordem.
     *
     * @throws WebhookSignatureException
     * @throws UnexpectedResponseException corpo fora do formato
     */
    public static function parse(string $secret, string $header, string $body, int $tolerance = self::DEFAULT_TOLERANCE): WebhookBatch
    {
        self::verifySignature($secret, $header, $body, $tolerance);
        try {
            $dados = json_decode($body, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException $e) {
            throw new UnexpectedResponseException('interage: corpo do webhook fora do formato: ' . $e->getMessage(), 0, $e);
        }
        if (!is_array($dados)) {
            throw new UnexpectedResponseException('interage: corpo do webhook fora do formato');
        }
        return WebhookBatch::fromArray($dados);
    }
}
